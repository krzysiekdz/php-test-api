<?php 

namespace App\Service;

use App\Entity\Inwentarz\Magazyn;
use App\Entity\Inwentarz\Pojazd;
use App\Entity\Inwentarz\PojazdLokalizacja;
use App\Entity\System\Jednostka;
use App\Entity\WydrukKonfig\SzkolenieSkierowanieKonfig;
use App\Entity\WydrukKonfig\SzkolenieSkierowanieKonfigSection;
use App\Repository\Inwentarz\MagazynRepository;
use App\Repository\Inwentarz\PojazdLokalizacjaRepository;
use App\Repository\Inwentarz\PojazdRepository;
use App\Repository\WydrukKonfig\SzkolenieSkierowanieKonfigRepository;
use App\Repository\WydrukKonfig\SzkolenieSkierowanieKonfigSectionRepository;
use Doctrine\ORM\EntityManagerInterface;

class InitialDataService {

    public function __construct(
        protected SzkolenieSkierowanieKonfigRepository $repo,
        protected SzkolenieSkierowanieKonfigSectionRepository $sectionsRepo,
        protected PojazdLokalizacjaRepository $pojazdLokRepo,
        protected MagazynRepository $magazynRepo,
        protected PojazdRepository $pojazdRepo,
        ) {
    }

    public function createSzkolenieSkierowanieKonfig(Jednostka $jednostka) {
        $konfig = $this->repo->getKonfig($jednostka);
        if(!$konfig) {
            $konfig = new SzkolenieSkierowanieKonfig();
            $konfig->initDefaults();
            $konfig->setUserCreated( $jednostka->getOwner() );
            $konfig->setJednostka($jednostka);
            $konfig->setTitle('KARTA SKIEROWANIA');
            $konfig->setTableTitle('DANE SŁUCHACZA');
            $konfig->setOswiadczenie('Ja niżej podpisany/a potwierdzam poprawność moich danych osobowych zawartych w karcie skierowania i oświadczam, że zgodnie z art. 14 ust. 1 i 2 ogólnego Rozporządzenia Parlamentu Europejskiego i Rady (UE) 2016/679 z dnia 27 kwietnia 2016 r. w sprawie ochrony osób fizycznych w związku z przetwarzaniem danych osobowych i w sprawie swobodnego przepływu takich danych oraz uchylenia dyrektywy 95/46/WE (RODO), zostałem zapoznany z klauzulą o następującej treści:');
            $konfig->setOswiadczenieTitle('OŚWIADCZENIE OSOBY KIEROWANEJ NA SZKOLENIE');
            $konfig->setKlauzulaTitle('KLAUZULA INFORMACYJNA');
            $konfig->setKierowanyTitle('Oświadczam, że kierowany/-a:');
            $konfig->setIsHiddenDate(false);
            $this->repo->save($konfig);

            $sections = [
                ['section' => 'klauzula', 'corder' => 1, 'content' => 'Administratorem przetwarzającym Pani/Pana dane osobowe jest: Komendant Powiatowy Państwowej Straży Pożarnej w UZUPEŁNIĆ (adres: UZUPEŁNIĆ, ul. UZUPEŁNIĆ, tel. UZUPEŁNIĆ)'],
                ['section' => 'klauzula', 'corder' => 2, 'content' => 'W Komendzie Wojewódzkiej Państwowej Straży Pożarnej w UZUPEŁNIĆ wyznaczony został Inspektor Ochrony Danych: (adres: UZUPEŁNIĆ, ul. UZUPEŁNIĆ, tel. UZUPEŁNIĆ)'],
                ['section' => 'klauzula', 'corder' => 3, 'content' => 'Pani/Pana dane osobowe są przetwarzane na podstawie art. 6 ust. 1 lit. e) RODO w związku z art. 10 ust. 1 pkt 5, art. 12 ust.5 pkt 14 oraz art. 13 ust.6 pkt 15 ustawy z dnia 24 sierpnia 1991 r. o Państwowej Straży Pożarnej w celu przeprowadzenia procesu kształcenia w trakcie szkolenia kierującego działaniem ratowniczym dla strażaka ratownika ochotniczych straży pożarnych (Dowódcy OSP).'],
                ['section' => 'klauzula', 'corder' => 4, 'content' => 'Administrator przetwarza dane osobowe osób uczestniczących w szkoleniu wyłącznie w celu podanym powyżej.'],
                ['section' => 'klauzula', 'corder' => 5, 'content' => 'Odbiorcą danych mogą być inne organy na mocy przepisów odrębnych ustaw, zespoły egzaminacyjne wyznaczone przez komendę wojewódzką właściwą dla organizatora szkolenia oraz podmioty świadczące usługi dla administratora na zasadzie powierzenia danych osobowych.'],
                ['section' => 'klauzula', 'corder' => 6, 'content' => 'Pani/Pana dane osobowe pochodzą od podmiotu kierującego na szkolenie.'],
                ['section' => 'klauzula', 'corder' => 7, 'content' => 'Kategorie Pani/Pana danych osobowych niezbędnych w procesie realizacji szkolenia zostały określone we wzorze skierowania na szkolenie.'],
                ['section' => 'klauzula', 'corder' => 8, 'content' => 'Dane osobowe są przechowywane wyłącznie przez okres niezbędny do realizacji procesu szkolenia, a następnie - w celach archiwizacyjnych - przez czas określony w Jednolitym Rzeczowym Wykazie Akt dla jednostek organizacyjnych PSP.'],
                ['section' => 'klauzula', 'corder' => 9, 'content' => 'Przysługuje Pani/Panu prawo do żądania od administratora dostępu do treści swoich danych, ich sprostowania, ograniczenia przetwarzania, wniesienia sprzeciwu wobec przetwarzania.'],
                ['section' => 'klauzula', 'corder' => 10, 'content' => 'Wniesienia skargi do organu nadzorczego, którym jest Prezes Urzędu Ochrony Danych Osobowych z siedzibą w Warszawie, przy ul. Stawki 2, 00-193 Warszawa, jeżeli uzna Pani/Pan, że przetwarzanie narusza przepisy RODO.'],
                ['section' => 'klauzula', 'corder' => 11, 'content' => 'Pani/Pana dane osobowe nie będą przekazywane do państwa trzeciego lub organizacji międzynarodowej.'],
                ['section' => 'klauzula', 'corder' => 12, 'content' => 'Podanie danych osobowych Komendantowi Powiatowemu Państwowej Straży Pożarnej jest warunkiem niezbędnym w procesie szkolenia, a konsekwencją ich niepodania jest brak możliwości zakwalifikowania na szkolenie.'],
                ['section' => 'klauzula', 'corder' => 13, 'content' => 'Przetwarzanie podanych przez Panią/Pana danych osobowych nie będzie podlegało zautomatyzowanemu podejmowaniu decyzji, w tym profilowaniu, o którym mowa w art. 22 ust. 1 i 4 RODO.'],
                
                ['section' => 'kierowany', 'corder' => 1, 'content' => 'spełnia wymagania określone w programie szkolenia,'],
                ['section' => 'kierowany', 'corder' => 2, 'content' => 'posiada zaświadczenie lekarskie o braku przeciwskazań do udziału w działaniach ratowniczo- gaśniczych zgodnie z obowiązującymi aktami prawnymi,'],
                ['section' => 'kierowany', 'corder' => 3, 'content' => 'posiada ubezpieczenie od następstw nieszczęśliwych wypadków ważne na czas szkolenia,'],
                ['section' => 'kierowany', 'corder' => 4, 'content' => 'posiada zaświadczenie ukończenia szkolenia strażaków ratowników OSP lub spełnienie równorzędnych wymagań'],
                ['section' => 'kierowany', 'corder' => 5, 'content' => 'został/a wyposażony/a w umundurowanie i sprzęt, które posiadają aktualne świadectwa dopuszczenia do użytkowania w jednostkach ochrony przeciwpożarowej, są sprawne, spełniają wymogi zgodne z wytycznymi producenta i posiadają aktualny czasookres użytkowania na czas trwania szkolenia.'],
            ];

            foreach($sections as $s) {
                $section = new SzkolenieSkierowanieKonfigSection();
                $section->initDefaults();
                $section->setUserCreated( $jednostka->getOwner() );
                $section->setKonfig($konfig);
                $section->setSection($s['section']);
                $section->setCorder($s['corder']);
                $section->setContent($s['content']);
                $this->sectionsRepo->save($section);
            }

            $this->repo->flush();
            $this->sectionsRepo->flush();
        }
        return $konfig;
    }

    public function checkPojazdLokalizacja(Jednostka $jednostka) {
        $lokalizacja = $this->pojazdLokRepo->getLokalizacje($jednostka?->getId() ?? 0);
        if(!$lokalizacja) {
            $lokalizacja = new PojazdLokalizacja();
            $lokalizacja->initDefaults();
            $lokalizacja->setUserCreated( $jednostka->getOwner() );
            $lokalizacja->setJednostka($jednostka);
            $lokalizacja->setNazwa('Skrytka 1');
            $this->pojazdLokRepo->save($lokalizacja, true);
        }
        return $lokalizacja;
    }

    public function checkPojazd(Jednostka $jednostka) {
        $it = $this->pojazdRepo->getPojazdy($jednostka?->getId() ?? 0);
        if(!$it) {
            $it = new Pojazd();
            $it->initDefaults();
            $it->setUserCreated( $jednostka->getOwner() );
            $it->setJednostka($jednostka);
            $it->setProducent('Pojazd');
            $it->setMarka('Pojazd');
            $it->setNrRej('Nr rej');
            $this->pojazdRepo->save($it, true);
        }
        return $it;
    }

    public function checkMagazyn(Jednostka $jednostka) {
        $it = $this->magazynRepo->getMagazyny($jednostka?->getId() ?? 0);
        if(!$it) {
            $it = new Magazyn();
            $it->initDefaults();
            $it->setUserCreated( $jednostka->getOwner() );
            $it->setJednostka($jednostka);
            $it->setNazwa('Magazyn główny');
            $this->magazynRepo->save($it, true);
        }
        return $it;
    }
    
}