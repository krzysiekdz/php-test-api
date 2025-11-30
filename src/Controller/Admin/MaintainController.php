<?php

namespace App\Controller\Admin;

use App\Entity\System\Dict;
use App\Entity\System\User;
use App\Repository\System\DictRepository;
use App\Repository\System\UserRepository;
use App\Service\SprzetKatService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isLocal;

#[Route(path: 'v1/admin/maintain')]
class MaintainController extends AbstractController {

    function __construct(protected DictRepository $dictRepo, protected UserRepository $userRepo) {
    }

    #[Route(path:'/run', methods:['GET'])]
    function run(Request $req) : Response {

        if( $req->query->get('token') == '08992hjlkcvmzxmcnvaokdr92vc' ) {
            //  $this->createDictionaries();
            // $this->createUsers();
            return $this->json([]);   
        }
        return $this->json([], 404);
    }

    protected function createDictionaries() {
        //wyksztalcenie: type = 1
        // $this->saveDict( 'Wykształcenie podstawowe', 'WYKSZTALCENIE_PODSTAWOWE', 1, 1 );
        // $this->saveDict( 'Wykształcenie zasadnicze branżowe', 'WYKSZTALCENIE_ZASADNICZE_BRANZOWE');
        // $this->saveDict( 'Wykształcenie średnie branżowe', 'WYKSZTALCENIE_SREDNIE_BRANZOWE');
        // $this->saveDict( 'Wykształcenie średnie', 'WYKSZTALCENIE_SREDNIE');
        // $this->saveDict( 'Wykształcenie gimnazjalne', 'WYKSZTALCENIE_GIMNAZJALNE');
        // $this->saveDict( 'Wykształcenie zasadnicze zawodowe', 'WYKSZTALCENIE_ZASADNICZE_ZAWODOWE');
        // $this->saveDict( 'Wykształcenie wyższe', 'WYKSZTALCENIE_WYZSZE');
        
        //stopnie strażackie
        // $this->saveDict( 'Strażak', 'STOPIEN_STRAZAK', 2, 1 );
        // $this->saveDict( 'Starszy strażak', 'STOPIEN_STARSZY_STRAZAK');
        // $this->saveDict( 'Dowódca roty', 'STOPIEN_DOWODCA_ROTY');
        // $this->saveDict( 'Pomocnik dowódcy sekcji', 'STOPIEN_POMOCNIK_DOWODCY_SEKCJI');
        // $this->saveDict( 'Dowódca sekcji', 'STOPIEN_DOWODCA_SEKCJI');
        // $this->saveDict( 'Pomocnik dowódcy plutonu', 'STOPIEN_POMOCNIK_DOWODCY_PLUTONU');
        // $this->saveDict( 'Dowódca plutonu', 'STOPIEN_DOWODCA_PLUTONU');
        
        //badania
        // $this->saveDict( 'Badanie okresowe', 'BADANIE_OKRESOWE', 3, 1 );
        // $this->saveDict( 'Badanie psychotechniczne', 'BADANIE_PSYCHOTECHNICZNE');
        // $this->saveDict( 'Badanie psychologiczne', 'BADANIE_PSYCHOLOGICZNE');
        // $this->saveDict( 'Inne badanie', 'BADANIE_INNE');

        //szkolenia
        // $this->saveDict( 'Szkolenie BHP', 'SZKOLENIE_BHP', 4, 1);
        // $this->saveDict( 'Szkolenie obsługi sprzętu ochrony dróg oddechowych', 'SZKOLENIE_OCHRONY_ODDECH');
        // $this->saveDict( 'Szkolenie strażaków ratowników OSP część I', 'SZKOLENIE_SR1');
        // $this->saveDict( 'Szkolenie strażaków ratowników OSP część II', 'SZKOLENIE_SR2');
        // $this->saveDict( 'Szkolenie strażaków ratowników OSP kurs jednolity', 'SZKOLENIE_SRKJ');
        // $this->saveDict( 'Szkolenie podstawowe strażaków ratowników OSP', 'SZKOLENIE_PSR');
        // $this->saveDict( 'Szkolenie strażaków ratowników OSP w komorze dymowej', 'SZKOLENIE_KOMORA_DYMOWA');
        // $this->saveDict( 'Szkolenie z zakresu kwalifikowanej pierwszej pomocy', 'SZKOLENIE_PIERWSZA_POMOC');
        // $this->saveDict( 'Egzamin potwierdzający uprawnienia w zakresie kwalifikowanej pierwszej pomocy', 'SZKOLENIE_EGZAMIN_PIERWSZA_POMOC');
        // $this->saveDict( 'Szkolenie kierowców konserwatorów sprzętu ratowniczego OSP', 'SZKOLENIE_KIEROWCA_KONSERW');
        // $this->saveDict( 'Szkolenie z zakresu ratownictwa technicznego dla strażaków ratowników OSP', 'SZKOLENIE_RATWON_TECHN');
        // $this->saveDict( 'Szkolenie strażaków ratowników OSP z zakresu działań przeciwpowodziowych oraz ratownictwa na wodach', 'SZKOLENIE_PRZECIWPOW');
        // $this->saveDict( 'Szkolenie dowódców OSP', 'SZKOLENIE_DOWODCOW');
        // $this->saveDict( 'Szkolenie naczelników OSP', 'SZKOLENIE_NACZELNIKOW');
        // $this->saveDict( 'Szkolenie komendantów gminnych ZOSP RP', 'SZKOLENIE_KOMENDANTOW');
        // $this->saveDict( 'Kierowca pojazdów uprzywilejowanych C', 'SZKOLENIE_UPRZYW_C');
        // $this->saveDict( 'Kierowca pojazdów uprzywilejowanych B', 'SZKOLENIE_UPRZYW_B');
        // $this->saveDict( 'Szkolenie w zakresie ratownictwa chemicznego i ekologicznego', 'SZKOLENIE_CHEM_EKO');
        // $this->saveDict( 'Szkolenie z zakresu ratownictwa wysokościowego', 'SZKOLENIE_WYSOKOSC');
        // $this->saveDict( 'Szkolenie w zakresie eksploatacji, obsługi i konserwacji samochodów z drabiną mechaniczną', 'SZKOLENIE_KONSERW_DRAB_MECH');
        // $this->saveDict( 'Szkolenie w zakresie eksploatacji, obsługi i konserwacji samochodów z podnośnikiem', 'SZKOLENIE_KONSERW_PODNOSN');
        // $this->saveDict( 'Szkolenie w zakresie ratownictwa wodnego', 'SZKOLENIE_RATOW_WODNEGO');
        // $this->saveDict( 'Szkolenie dla grup poszukiwawczo-ratowniczych', 'SZKOLENIE_POSZUK_RATOW');
        // $this->saveDict( 'Szkolenie z zakresu kierowania ruchem drogowym', 'SZKOLENIE_KIER_RUCH_DROGOWY');
        // $this->saveDict( 'Szkolenie z zakresu przyjmowania śmigłowca LPR', 'SZKOLENIE_LPR');
        // $this->saveDict( 'Ratownik medyczny', 'SZKOLENIE_RATOWN_MED');
        // $this->saveDict( 'Zasady pracy w radiowej sieci UKF PSP', 'SZKOLENIE_UKF_PSP');
        // $this->saveDict( 'Kurs specjalistyczny sterników motorowodnych', 'SZKOLENIE_STERNIKOW');
        // $this->saveDict( 'Kurs specjalistyczny stermotorzystów', 'SZKOLENIE_STERMOTORZYSTOW');
        // $this->saveDict( 'Kurs drwala pilarza', 'SZKOLENIE_DRWAL_PILARZ');
        // $this->saveDict( 'Kurs operatora pilarek', 'SZKOLENIE_OPERATOR_PILAREK');
        // $this->saveDict( 'Szkolenie inne', 'SZKOLENIE_INNE');

        //funkcje zarząd
        // $this->saveDict( 'Prezes',  'ZARZAD_PREZES', 5, 1 );
        // $this->saveDict( 'Wiceprezes',  'ZARZAD_WICEPREZES');
        // $this->saveDict( 'Naczelnik',  'ZARZAD_NACZELNIK');
        // $this->saveDict( 'Zastępca naczelnika',  'ZARZAD_ZCA_NACZELNIKA');
        // $this->saveDict( 'Sekretarz',  'ZARZAD_SEKRETARZ');
        // $this->saveDict( 'Skarbnik',  'ZARZAD_SKARBNIK');
        // $this->saveDict( 'Gospodarz',  'ZARZAD_GOSPODARZ');
        // $this->saveDict( 'Kronikarz',  'ZARZAD_KRONIKARZ');

        //funkcje komisja rewizyjna
        // $this->saveDict( 'Przewodniczący', 'KOMISJA_PRZEWODNICZACY', 6, 1 );
        // $this->saveDict( 'Wiceprzewodniczący', 'KOMISJA_WICEPRZEWODNICZACY' );
        // $this->saveDict( 'Sekretarz komisji', 'KOMISJA_SEKRETARZ' );

        //prawo jazdy
        // $this->saveDict( 'Prawo jazdy', 'PRAWO_JAZDY_ZWYKLE', 7, 1 );
        // $this->saveDict( 'Zezwolenie na kier. poj. uprzywilejowanym', 'PRAWO_JAZDY_UPRZYWIL', );

        //rodzaje paliw
        // $this->saveDict( 'PB 95', 'PALIWO_PB_95', 8, 1 );
        // $this->saveDict( 'PB 98', 'PALIWO_PB_98');
        // $this->saveDict( 'ON', 'PALIWO_ON');
        // $this->saveDict( 'LPG', 'PALIWO_LPG');

        //kategorie sprzętu
        // $this->saveDict( 'Agregaty prądotwórcze', 'SPRZET_01', 9, 1);
        // $this->saveDict( 'Aparaty oddechowe', 'SPRZET_02');
        // $this->saveDict( 'Armatura pożarnicza', 'SPRZET_03');
        // $this->saveDict( 'Buty', 'SPRZET_04');
        // $this->saveDict( 'Drabiny', 'SPRZET_05');
        // $this->saveDict( 'Hełmy', 'SPRZET_06');
        // $this->saveDict( 'Inne', 'SPRZET_07');
        // $this->saveDict( 'Kombinezony', 'SPRZET_08');
        // $this->saveDict( 'Kominiarki', 'SPRZET_09');
        // $this->saveDict( 'Latarki i oświetlenie terenu', 'SPRZET_10');
        // $this->saveDict( 'Motopompy i pompy', 'SPRZET_11');
        // $this->saveDict( 'Mundury', 'SPRZET_12');
        // $this->saveDict( 'Odzież ochronna', 'SPRZET_13');
        // $this->saveDict( 'Piły i pilarki', 'SPRZET_14');
        // $this->saveDict( 'Ratownictwo techniczne', 'SPRZET_15');
        // $this->saveDict( 'Ratownictwo wodne', 'SPRZET_16');
        // $this->saveDict( 'Ratownictwo wysokościowe', 'SPRZET_17');
        // $this->saveDict( 'Rękawice', 'SPRZET_18');
        // $this->saveDict( 'Sprzęt gaśniczy', 'SPRZET_19');
        // $this->saveDict( 'Sprzęt łączności', 'SPRZET_20');
        // $this->saveDict( 'Sprzęt medyczny', 'SPRZET_21');
        // $this->saveDict( 'Sprzęt na zawody', 'SPRZET_22');
        // $this->saveDict( 'Sprzęt ochrony osobistej', 'SPRZET_23');
        // $this->saveDict( 'Syreny', 'SPRZET_24');
        // $this->saveDict( 'Środki pianotwórcze/proszki', 'SPRZET_25');
        // $this->saveDict( 'Wentylatory', 'SPRZET_26');
        // $this->saveDict( 'Węże', 'SPRZET_27');

        //jednostki miary
        // $this->saveDict( 'szt.', 'JM_SZT', 10, 1 );
        // $this->saveDict( 'm2', 'JM_M2');
        // $this->saveDict( 'm3', 'JM_M3');
        // $this->saveDict( 'kg', 'JM_KG');
        // $this->saveDict( 't', 'JM_T');
        // $this->saveDict( 'litry', 'JM_LITRY');
        // $this->saveDict( 'para', 'JM_PARA');

        //rodzaj wyjazdu
        // $this->saveDict( 'Akcja powodziowa', 'WYJAZD_AKCJA_POWODZIOWA', 11, 1);
        // $this->saveDict( 'Fałszywy alarm', 'WYJAZD_FALSZYWY_ALARM');
        // $this->saveDict( 'Inne', 'WYJAZD_INNE');
        // $this->saveDict( 'Miejscowe zagrożenie', 'WYJAZD_MIEJSCOWE_ZAGROZENIE' );
        // $this->saveDict( 'Pożar', 'WYJAZD_POZAR');
        // $this->saveDict( 'Ratownictwo chemiczne', 'WYJAZD_RATOWNICTWO_CHEMICZNE');
        // $this->saveDict( 'Wichura', 'WYJAZD_WICHURA');
        // $this->saveDict( 'Wypadek drogowy', 'WYJAZD_WYPADEK_DROGOWY');
        // $this->saveDict( 'Zabezpieczenie terenu', 'WYJAZD_ZABEZPIECZENIE_TERENU' );

        //typ zawodów
        // $this->saveDict( 'Szczebel gminny', 'ZAWODY_GMINA', 12, 1);
        // $this->saveDict( 'Szczebel powiatowy', 'ZAWODY_POWIAT');
        // $this->saveDict( 'Szczebel wojewódzki', 'ZAWODY_WOJEWODZTWO');
        // $this->saveDict( 'Szczebel krajowy', 'ZAWODY_KRAJ');
        // $this->saveDict( 'Szczebel międzynarodowy', 'ZAWODY_MIEDZYNARODOWE');

        //typ składki
        // $this->saveDict( 'Roczna', 'SKLADKA_ROCZNA', 14, 1);
        // $this->saveDict( 'Okolicznościowa', 'SKLADKA_OKOLICZNOSCIOWA');
        // $this->saveDict( 'Inna', 'SKLADKA_INNA');

        //formy płatności
        // $this->saveDict( 'Gotówka', 'PLATNOSC_GOTOWKA', 15, 1);
        // $this->saveDict( 'Przelew bankowy', 'PLATNOSC_PRZELEW');
        // $this->saveDict( 'Karta', 'PLATNOSC_KARTA');
        // $this->saveDict( 'Za pobraniem', 'PLATNOSC_POBRANIE');
        // $this->saveDict( 'Przedpłata', 'PLATNOSC_PRZEDPLATA');
        // $this->saveDict( 'Kompensata', 'PLATNOSC_KOMPENSATA');
        // $this->saveDict( 'Barter', 'PLATNOSC_BARTER');
        // $this->saveDict( 'Inna', 'PLATNOSC_INNA');


        // ------ api do tego miejsca
        //typ dokumentu
        // $this->saveDict( 'Protokół z walnego zebrania sprawozdawczego', 'DOK_PROTOKOL_ZEBRANIE', 13, 1);
        // $this->saveDict( 'Zał. nr 1 do protokołu: Lista obecności członków', 'DOK_ZAL1_LISTA_OBECNOSCI');
        // $this->saveDict( 'Zał. nr 2 do protokołu: Sprawozdanie z działalności OSP', 'DOK_ZAL2_SPRAWOZDANIE');
        // $this->saveDict( 'Plan finansowy', 'DOK_PLAN_FINANSOWY');
        // $this->saveDict( 'Sprawozdanie finansowe', 'DOK_SPRAWOZDANIE_FINANSOWE');
        // $this->saveDict( 'Zał. nr 4: Raport OSP', 'DOK_ZAL4_RAPORT');
        // $this->saveDict( 'Inne', 'DOK_INNE');

        // wyjazdy gospodarcze
        $this->saveDict( 'Zabezpieczenie imprezy', 'WYJAZD_GOSP_ZABEZPIECZENIE_IMPREZY', 16, 1);
        $this->saveDict( 'Lokalne zagrożenie', 'WYJAZD_GOSP_LOKALNE_ZAGROZENIE');
        $this->saveDict( 'Ćwiczenia', 'WYJAZD_GOSP_CWICZENIA');
        $this->saveDict( 'Szkolenie', 'WYJAZD_GOSP_SZKOLENIE');
        $this->saveDict( 'Wyjazd serwisowy', 'WYJAZD_GOSP_SERWIS');
        $this->saveDict( 'Zawody', 'WYJAZD_GOSP_ZAWODY');
        $this->saveDict( 'Transport', 'WYJAZD_GOSP_TRANSPORT');
        $this->saveDict( 'Tankowanie', 'WYJAZD_GOSP_TANKOWANIE');
        $this->saveDict( 'Inne', 'WYJAZD_GOSP_INNE');
        $this->dictRepo->flush();
    }

    protected int $dictCtr = 0;
    protected int $dictType = 0;

    protected function saveDict( string $title, string $ident, int $type = 0, int $order = 0 ) {
        if( $order > 0 ) { $this->dictCtr = $order; }
        else if ( $order == 0  ) { $this->dictCtr++; }
        else { $this->dictCtr = 1; }

        if( $type > 0 ) { $this->dictType = $type; }
        
        $this->dictRepo->save( Dict::create( $title, $this->dictType, $ident, $this->dictCtr ) );
    }

    protected function createUsers() {
        // $this->userRepo->save( User::create( 'Krzysztof', 'Dzieżyk', 'krzysiek@mail.pl', '123456', 100 ) );
        // $this->userRepo->save( User::create( 'Kamil', 'Bednarczyk', 'kamil@mail.pl', '123456', 100 ) );
        // $this->userRepo->save( User::create( 'Przemysław', 'Bednarczyk', 'przemek@mail.pl', '123456', 100 ) );

        // $this->userRepo->flush();
    }


    #[Route(path:'/test', methods:['GET'])]
    function test(Request $req, SprzetKatService $sprzetKat) : Response {

       $r = $sprzetKat->getKategorie();

        return $this->json(['data' => $r ]); 
    }


}