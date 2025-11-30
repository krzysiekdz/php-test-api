<?php

namespace App\Controller\System;

use App\Controller\BaseController;
use App\Entity\System\User;
use App\Entity\System\UserAction;
use App\Repository\System\UserActionRepository;
use App\Repository\System\UserRepository;
use App\Util\ResponseData;
use Exception;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\asArray;
use function App\Util\createHtmlEmail;
use function App\Util\getEmailView;
use function App\Util\isLocal;
use function App\Util\passwordValidate;

#[Route(path: 'v1/system/users')] //name:'v1_system_users_'
class UserController extends BaseController {

    public function __construct(
        UserRepository $repo,
        protected MailerInterface $mailer,
        protected UserActionRepository $userActionRepo
    ) {
        $this->repo = $repo;
    }

    protected function isSessionRequired(string $action): bool {
        if( $action == 'create' ) { return false; }
        return true; 
    }

    protected function checkPermissions(string $action, mixed &$data, Request $req): array {
        if( $action == 'create' ) return [];

        if( $this->user->isSuperAdmin() ) return [];

        if( $action == 'list' ) return ['Nie znaleziono'];

        /** @var User */ $u = $data;
        if( in_array( $action, ['update', 'get', 'delete'] ) ) {
            if( $this->user->getId() != $u->getId() ) return ['Nie znaleziono.'];
        }

        return [];
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var User */ $user = $data;
        if( $user->isStrazak() ) { //rejestrujac sie poprzez ten kontroler, uzytkownik strazak zawsze traktowany jako zakładający jednostkę
            $user->setCzyRejestracjaJednostki(true); //czy pokazać formularz rejestracji jednostki przy pierwszym logowaniu
        }
        $this->userActionRepo->save( UserAction::create(1, $user) ) ; // 1 - rejestracja nowego uzytkownika

        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var User */ $user = $data;
        $res = [];
        //wysłanie maila z linkiem aktywujacym konto
        /** @var UserAction */  $userReg = $this->userActionRepo->findOneBy([ 'user' => $user, 'type' => 1]);
        if( $userReg ) {
            try {
                // if( !isLocal() ) { //tylko na produkcji wysyłamy email
                    $html = getEmailView('aktywacja-konta', ['activate_id' => $userReg->getHash()]);
                    $email = createHtmlEmail( $user->getEmail(), 'Rejestracja użytkownika', $html );
                    $this->mailer->send( $email );
                // }
            } catch( Exception $e ) {
                $res[] = 'Nie można wysłać maila aktywacyjnego: ' . $e->getMessage();
            }
        }
          
        return $res;
    }

    protected function onUpdate(mixed &$data, Request $req): array {
        /** @var User */ $user = $data;
        if( $this->user->isSuperAdmin() ) { //jeśli to super admin, to dozwolone dodatkowe modyfikacje
            $status = $req->request->get('status', -1);
            if( $status >= 0 ) $user->setStatus( $status );

            $type = $req->request->get('type', -1);
            if( $type >= 0 ) $user->setType( $type );

            $passw = $req->request->get('password', -1);
            if( $passw >= 0 ) { 
                $user->setPassword( $passw ); 
                $user->setPasswordHash( $passw );
            }
        }
        return [];
    }

    #[Route(path: '/activate/{hash}', methods: ['PUT'])]
    public function activateUser(string $hash) {
        try {
            /** @var UserAction */  
            $userReg = $this->userActionRepo->findOneBy([ 'hash' => $hash, 'type' => 1]);
            if( !$userReg ) {
                return $this->json( ResponseData::messages( 'Nie można aktywować konta. Być może konto jest już aktywne.' ) , 404); 
            }
            /** @var User */
            $user = $userReg->getUser();
            $user->setStatus(1);
            $this->repo->save( $user );
            $this->userActionRepo->remove( $userReg, true );
            return $this->json([]);
        }
        catch( Exception $e ) {
            return $this->json( 
                ResponseData::messages( 'Operacja zakończona niepowodzeniem', $e->getMessage() ) , 
                400
            );
        }
    }

    #[Route(path: '/join/{hash}', methods: ['PUT'])]
    public function joinUser(string $hash, Request $req) {
        try {
            /** @var UserAction */  
            $userAct = $this->userActionRepo->findOneBy([ 'hash' => $hash, 'type' => 3]);
            if( !$userAct ) {
                return $this->json( ResponseData::messages( 'Nie można ustawić hasła.' ) , 404); 
            }

            /** @var User */
            $user = $userAct->getUser();

            $password = $req->request->get('password', null);

            if( $password === null ) { //jeśli nie podano hasła, zwracamy dane użytkownika - w aplikacji wyswietlamy e-mail osoby
                return $this->json( ResponseData::data( $user ) );
            }

            $err = passwordValidate( $password );
            if( count($err) ) {
                return $this->json( ResponseData::messages( $err[0] ) , 400); 
            }

            $user->setStatus(1); //aktytowanie konta
            $user->setPasswordHash( $password ); //ustawienie hasła
            $this->repo->save( $user );
            $this->userActionRepo->remove( $userAct, true );
            return $this->json( ResponseData::data( $user ) );
        }
        catch( Exception $e ) {
            return $this->json( 
                ResponseData::messages( 'Operacja zakończona niepowodzeniem', $e->getMessage() ) , 
                400
            );
        }
    }

    //delete? - co z usuwaniem?


    #[Route(path: '/password-reset-step-1', methods: ['POST'])]
    public function passwordResetStep1(Request $req) {
        try {
            $email = $req->request->get('email', null);
            
            if (!$email) {
                return $this->json(ResponseData::messages('Sprawdź pocztę email.'), 200);
            }

            // Odszukać użytkownika po emailu
            /** @var User */
            $user = $this->repo->findOneBy(['email' => $email]);
            if (!$user) {
                return $this->json(ResponseData::messages('Sprawdź pocztę email.'), 200);
            }

            // Sprawdzić czy istnieje już akcja resetu hasła nie starsza niż 1 dzień
            $oneDayAgo = new \DateTime('-1 day');
            $existingAction = $this->userActionRepo->createQueryBuilder('ua')
                ->where('ua.user = :user')
                ->andWhere('ua.type = :type')
                ->andWhere('ua.date_created > :oneDayAgo')
                ->setParameter('user', $user)
                ->setParameter('type', 2) // type 2 for password reset
                ->setParameter('oneDayAgo', $oneDayAgo)
                ->getQuery()
                ->getOneOrNullResult();

            if (!$existingAction) {
                // Usunąć stare akcje resetu hasła dla tego użytkownika
                $oldActions = $this->userActionRepo->findBy(['user' => $user, 'type' => 2]);
                foreach ($oldActions as $oldAction) {
                    $this->userActionRepo->remove($oldAction);
                }

                // Utworzyć nową akcję resetu hasła
                $newAction = UserAction::create(2, $user); // type 2 for password reset
                $newAction->genXCodeHash(6); //generacja 6-cyfrowego kodu
                $this->userActionRepo->save($newAction, true);

                // Wysłać mail z kodem resetu hasła
                try {
                    $html = getEmailView('reset-hasla', ['reset_hash' => $newAction->getHash()]);
                    $email = createHtmlEmail($user->getEmail(), 'Reset hasła', $html);
                    $this->mailer->send($email);
                } catch (Exception $e) {
                    // return $this->json(ResponseData::messages('Nie można wysłać maila z kodem resetu: ' . $e->getMessage()), 500);
                    return $this->json(ResponseData::messages('Sprawdź pocztę email.'), 200);
                }
            }

            return $this->json(ResponseData::messages('Sprawdź pocztę email.'));
            
        } catch (Exception $e) {
            return $this->json(
                ResponseData::messages('Operacja zakończona niepowodzeniem', $e->getMessage()),
                400
            );
        }
    }

    /*
    prompt:
    write method passwordResetStep2 which:
    takes resetCode, email and password
    when there is no password, then it only checks validity of resetCode, so it:
    checks if code exists for this email with type=2
    for every invalid email check, it increases counter filed in UserAction
    if counter exceeds 3, then removes action
    when resetCode is OK, it returns success = 200
    when there is password, it also checks email and resetCode, and the same way, but in the end, it sets new password and removes UserAction
    */

    #[Route(path: '/password-reset-step-2', methods: ['POST'])]
    public function passwordResetStep2(Request $req) {
        try {
            $resetCode = $req->request->get('resetCode', null);
            $email = $req->request->get('email', null);
            $password = $req->request->get('password', null);
            
            if (!$resetCode || !$email) {
                return $this->json(ResponseData::messages('Nieprawidłowy kod.'), 400);
            }

            // Find user by email
            /** @var User */
            $user = $this->repo->findOneBy(['email' => $email]);
            if (!$user) {
                return $this->json(ResponseData::messages('Nieprawidłowy kod.'), 400);
            }

            // Find reset action by code and user
            /** @var UserAction */
            $resetAction = $this->userActionRepo->findOneBy([
                'hash' => $resetCode,
                'user' => $user,
                'type' => 2
            ]);

            if (!$resetAction) {
                return $this->json(ResponseData::messages('Nieprawidłowy kod.'), 400);
            }

            // Increase counter for invalid attempts tracking
            // $counter = $resetAction->getCounter() + 1;
            // $resetAction->setCounter($counter);

            // If counter exceeds 3, remove action
            // if ($counter > 3) {
            //     $this->userActionRepo->remove($resetAction, true);
            //     return $this->json(ResponseData::messages('Kod resetowania wygasł z powodu zbyt wielu prób.'), 400);
            // }

            // Save updated counter
            // $this->userActionRepo->save($resetAction);

            // If no password provided, just validate the code
            if (!$password) {
                // Reset counter to 0 on successful validation
                // $resetAction->setCounter(0);
                $this->userActionRepo->save($resetAction, true);
                return $this->json(ResponseData::messages('OK'));
            }

            // Validate password
            $err = passwordValidate($password);
            if (count($err)) {
                return $this->json(ResponseData::messages($err[0]), 400);
            }

            // Set new password and remove reset action
            $user->setPasswordHash($password);
            $this->repo->save($user);
            $this->userActionRepo->remove($resetAction, true);
            
            return $this->json(ResponseData::messages('Hasło zostało pomyślnie zmienione.'));
            
        } catch (Exception $e) {
            return $this->json(
                ResponseData::messages('Operacja zakończona niepowodzeniem', $e->getMessage()),
                400
            );
        }
    }
}