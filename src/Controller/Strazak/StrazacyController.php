<?php

namespace App\Controller\Strazak;

use App\Controller\BaseController;
use App\Entity\Strazak\Strazak;
use App\Entity\Strazak\StrazakAttach;
use App\Entity\System\User;
use App\Entity\System\UserAction;
use App\Entity\Wyjazdy\WyjazdStrazak;
use App\Repository\Inwentarz\InwentarzHistoriaRepository;
use App\Repository\Inwentarz\StrazakSprzetRepository;
use App\Repository\Strazak\StrazakAttachRepository;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\System\DictRepository;
use App\Repository\System\UserActionRepository;
use App\Repository\System\UserRepository;
use App\Repository\Wyjazdy\WyjazdRepository;
use App\Repository\Wyjazdy\WyjazdStrazakRepository;
use App\Service\FileService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\createHtmlEmail;
use function App\Util\genHash;
use function App\Util\getEmailView;
use function App\Util\isLocal;
use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-strazak/strazacy')]
class StrazacyController extends BaseController
{
    protected $moduleName = 'strazacy';

    public function __construct(
        StrazakRepository $repo,
        DictRepository $dictRepo,
        protected UserRepository $userRepo,
        protected MailerInterface $mailer,
        protected UserActionRepository $userActionRepo,
        protected StrazakAttachRepository $attachRepo,
        protected WyjazdStrazakRepository $wyjazdStrazakRepo,
        protected FileService $fileService,
        protected WyjazdRepository $wyjazdRepo,
        protected InwentarzHistoriaRepository $historiaRepo ,
        protected StrazakSprzetRepository $strazakSprzetRepo,    
    ) {
        $this->repo = $repo;
        $this->dictRepo = $dictRepo;
    }

    protected $dictFields = ['stopien', 'wyksztalcenie', 'zarzad', 'komisja'];

    protected function checkPermissions(string $action, mixed &$data, Request $req): array
    {
        /** @var Strazak */ $strazak = $data;
        if ($this->user->isSuperAdmin()) return [];

        if (!$this->session->getIsActiveLicense()) return ['Licencja nieaktywna!'];

        if ($action == 'list') {
            if ($this->user->isNadzorca() || ($this->strazak?->isAdmin())) {
                return [];
            }
            return ['Brak uprawnień']; //zwykły strazak nie moze listować innych strazakow
        }

        if ($action == 'create') {
            if ($this->strazak?->isAdmin()) return [];
            return ['Brak uprawnień'];
        }

        //sprawdzenie, ze strazak na jakim chcemy operowac, nalezy do jednostki, do jakiej jestesmy zalogowani
        if (!$strazak->czyNalezyDoJednostki($this->jednostka)) return ['Brak uprawnień'];

        if ($action == 'get') {
            if ($this->user->isNadzorca() || $this->strazak?->isAdmin()) return [];
            else if ($this->strazak->equals($strazak)) return [];
            return ['Brak uprawnień'];
        }

        if ($action == 'update') {
            if ($this->strazak?->isAdmin()) return [];
            else if ($this->strazak?->equals($strazak)) return [];
            return ['Brak uprawnień'];
        }

        if ($action == 'delete') {
            if ($this->strazak?->isAdmin()) return [];
            return ['Brak uprawnień'];
        }

        return ['Brak uprawnień'];
    }

    protected function passListCriteria(Request $req): array
    {
        $criteria = [
            'jednostka' => $this->jednostka,
        ];

        if (isQueryParam('role', $req)) $criteria['r.role'] = $req->query->get('role');
        if (isQueryParam('rodzaj', $req)) $criteria['r.rodzaj'] = $req->query->get('rodzaj');
        if (isQueryParam('status', $req)) $criteria['u.status'] = $req->query->get('status');
        if (isQueryParam('nouser', $req)) $criteria['#.nouser'] = $req->query->get('nouser');
        if (isQueryParam('in_actions', $req)) $criteria['r.in_actions'] = ($req->query->get('in_actions') == 'true') ? 1 : 0;
        if (isQueryParam('czy_opiekun_mdp', $req)) $criteria['r.czy_opiekun_mdp'] = ($req->query->get('czy_opiekun_mdp') == 'true') ? 1 : 0;
        if (isQueryParam('czy_jot', $req)) $criteria['r.czy_jot'] = ($req->query->get('czy_jot') == 'true') ? 1 : 0;

        return $criteria;
    }

    protected function onCreateUpdateExtra(mixed &$data, Request $req): array
    {
        /** @var Strazak */ $strazak = $data;

        //operacje dozwolone tylko dla admina 
        if ($this->strazak?->isAdmin()) {
            if ($role = (int)$req->request->get('role')) {
                if (($role == 2) || ($role == 3)) {
                    $strazak->setRole($role);
                }
            }

            $status = $req->request->get('status');
            if ($status !== null) {
                $strazak->setStatus($status);
            }
        }

        return [];
    }

    protected function onCreate(mixed &$data, Request $req): array
    {
        /** @var Strazak */ $strazak = $data;

        if ($strazak->getEmail()) {
            $found = $this->repo->findOneBy(['email' => $strazak->getEmail(), 'jednostka' => $this->jednostka]);
            if ($found) return ['Strażak o takim adresie e-mail już istnieje!'];
        }

        $strazak->setJednostka($this->jednostka);
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array
    {
        /** @var Strazak */ $strazak = $data;
        $res = [];

        if ($strazak->getEmail()) { //jeśli podano e-mail: tworzymy użytkownika lub podpinamy istniejącego
            $join_id = false;
            /** @var User */ $user = $this->userRepo->findOneBy(['email' => $strazak->getEmail()]);
            if (!$user) {
                $user = User::fromStrazak($strazak);
                $this->userRepo->save($user);
                /** @var UserAction */  $userPassAct = UserAction::create(3, $user);
                $this->userActionRepo->save($userPassAct);
                $join_id = $userPassAct->getHash();
            }
            $strazak->setUser($user);

            $this->repo->flush();

            if (!isLocal()) { //tylko na produkcji wysyłamy email
                if ($join_id) { //wysłanie maila z zaproszeniem do danego strażaka - pierwsze dołączenie
                    $html = getEmailView('join-user', ['join_id' => $join_id]);
                    $email = createHtmlEmail($strazak->getEmail(), 'Dołącz do swojej jednostki OSP', $html);
                    $this->mailer->send($email);
                } else { //wysłanie maila z informacją, że dołączony do kolejnej jednostki OSP
                    $html = getEmailView('join-user-info-only', []);
                    $email = createHtmlEmail($strazak->getEmail(), 'Dołącz do kolejnej jednostki OSP', $html);
                    $this->mailer->send($email);
                }
            }
        }

        $this->handleAttachments($data, $req);   
        $this->getStrazakImg($data);

        return $res;
    }

    protected $setEmailOnUpdate = false;

    protected function onUpdate(mixed &$data, Request $req): array
    {
        /** @var Strazak */ $strazak = $data;

        if ($req->request->get('email', '')) { //jeśli edycja adresu e-mail
            $emailBefore = $this->objBeforeUpdate['email'];
            if (!$emailBefore) { //jeśli nie był jeszcze ustawiony adres e-mail - pozwalamy na ustawienie
                $found = $this->repo->findOneBy(['email' => $strazak->getEmail(), 'jednostka' => $this->jednostka]);
                if ($found) return ['Strażak o takim adresie e-mail już istnieje!'];
                $this->setEmailOnUpdate = true;
            } else {
                $strazak->setEmail($emailBefore); //nadpisuje adres e-mail starym adresem - nie pozwalam na zmianę
            }
        }

        return [];
    }

    protected function afterUpdate(mixed &$data, Request $req): array
    {
        // sleep(5);
        if ($this->setEmailOnUpdate) {
            return $this->afterCreate($data, $req);
        }

        $this->handleAttachments($data, $req);   
        $this->getStrazakImg($data);
        return [];
    }

    protected function onGet(mixed &$data, Request $req): array
    {
        $this->getStrazakImg($data);
        return [];
    }

    protected function onListItem(mixed &$data, Request $req): void
    {
        $this->getStrazakImg($data);
    }

    // protected function getStrazakImg(mixed &$data, int $w, int $h)
    // {
    //     /** @var Strazak */ $strazak = $data;
    //     /** @var StrazakAttach */ $attach = $this->attachRepo->getStrazakImg($strazak, $w, $h);
    //     if ($attach) {
    //         $strazak->setImgUrl($attach->getUrl());
    //     }
    // }

    protected function getStrazakImg(mixed &$data)
    {
        /** @var Strazak */ $s = $data; 
        $originalUrl = $this->attachRepo->getStrazakImg($s, 0);
        $thumbUrl = $this->attachRepo->getStrazakImg($s, 1);
        $s->setImgUrl($originalUrl);
        $s->setImgUrlThumb($thumbUrl);
    }

    protected function handleAttachments(mixed &$data, Request $req) {
        /** @var Strazak */ $it = $data;
        if(empty($_FILES['img_upload'])) return;

        $f = $_FILES['img_upload'];//img_upload to glowne zdjecie, type = 1
        $attach = $it->getAttachmentOfType(1); //sprawdzenie czy zalacznik juz istnieje - powinien byc tylko jeden zalacznik o typie 1
        if($attach) {
            $this->fileService->removeUploadedFile($attach->getFilename(), $this->jednostka->getId(), $this->moduleName, $it->getId());
            $this->fileService->removeUploadedFile($this->fileService->getThumbName($attach->getFilename()), $this->jednostka->getId(), $this->moduleName, $it->getId());
            $attach->userUpdateDefaults($this->user);
        } else {
            $attach = new StrazakAttach();
            $attach->userInitDefaults($this->user);
            $attach->setStrazak($it);
            $attach->setType(1);
            $attach->setStatus(2);
        }
        $this->fileService->moveUploadedFile($f, $this->jednostka->getId(), $this->moduleName, $it->getId());

        $attach->setFilename($f['name']);
        $attach->setName($this->fileService->getFilename($f['name']));
        $attach->setExt($this->fileService->getFileExt($f['name']));
        $attach->setSize($f['size']/1000);
        if($attach->getId() == null) {
            $this->attachRepo->save($attach, true);
        }
        $attach->setHash(genHash($attach->getFilename(), $attach->getId()));
        $this->attachRepo->save($attach, true);
    }

    protected function onListExtra(Request $req): mixed
    {
        $res = [];

        if (isQueryParam('extra_wyjazd_id', $req)) {
            $wyjazd_id = (int)$req->query->get('extra_wyjazd_id');
            $w = $this->wyjazdRepo->getWyjazd($this->jednostka, $wyjazd_id);
            if($w) {
                $ws = $this->wyjazdStrazakRepo->getByWyjazd($w);
                $res['wyjazd_strazak'] = [];
                foreach ($ws as $i) {
                    /** @var WyjazdStrazak  */ $item = $i;
                    $res['wyjazd_strazak'][] = $item->getStrazak()->getId();
                }
            }
        }

        return $res;
    }

    protected function onDelete(mixed &$data, Request $req): array { 
        /** @var Strazak */ $item = $data;

        //sprawdzenie czy mozna ususnac - czy sa przypisania
        $rel = $this->strazakSprzetRepo->getStrazakRelations($item);
        if($rel) {
            return ['Nie można usunąć! Do tego strażaka jest już przypisany jakiś sprzęt.'];
        }

        //usuwanie historii przypisań sprzetu do strażaka
        $res = $this->historiaRepo->findBy(['strazak_src' => $item, 'jednostka' => $this->jednostka]);
        if($res) {
            foreach($res as $r) {
                $this->historiaRepo->remove($r);
            }
            $this->historiaRepo->flush();
        }
        $res = $this->historiaRepo->findBy(['strazak_dst' => $item, 'jednostka' => $this->jednostka]);
        if($res) {
            foreach($res as $r) {
                $this->historiaRepo->remove($r);
            }
            $this->historiaRepo->flush();
        }

        //usuwanie folderu z zalacznikami oraz informacji o zalacznikach z bazy
        $attach = $item->getAttachmentOfType(1); 
        if($attach) {
            $this->fileService->removeFolderData($this->jednostka->getId(), $this->moduleName, $item->getId());
            $this->attachRepo->remove($attach, true);
        }
        return []; 
    }
}
