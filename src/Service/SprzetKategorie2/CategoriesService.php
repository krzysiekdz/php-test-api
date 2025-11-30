<?php 

namespace App\Service\SprzetKategorie2;

class CategoriesService {

    /*
    skupmy się na kategorii: wyposazenie osobiste, umundurowanie i dodatki. Utwórz kategorie i podkategorie szczegółowo, zawierając dużo przykładów faktycznego sprzętu. Nazwy kategorii nie powinny być długie.

    ochotnicza straż pożarna, w jaki sposób można zkategoryzować inwentarz w straży pożarnej, jakie mogłyby być kategorie ogólne/główne a potem jakie podkategorie w nich zawarte? Kategorie powinny być wyłączne, tzn inwentarz powinien pasować tylko do jednej kategorii
    */


    public function getCategories() {
        return [
            include 'KatPojazdy2.php',
            include 'SprzetGasniczy.php',
            include 'SprzetRatTech.php',
            include 'SprzetRatWys.php',
            include 'SprzetRatWodne.php',
            include 'SprzetLacznosci.php',
            include 'SprzetMedyczny.php',
            include 'SprzetOchrDrogOdd.php',
            include 'SprzetOswietl.php',
            include 'WypOsob.php',
            include 'Umundurowanie.php',
            include 'WyposazenieRemizy.php',
        ];
    }

    public function getFlatCategories() {
        $categories = $this->getCategories();
        $flattened = [];

        $c = ['nazwa' => 'Kategoria główna'];
        $children = [];
        foreach ($categories as $cat) {
            $children[] = ['nazwa' => $cat['nazwa'], 'id' => $cat['id']];
        }
        usort($children, function($a, $b) {
            return strcmp($a['nazwa'], $b['nazwa']);
        });
        $c['children'] = $children;
        $flattened['__'] = $c;

        foreach ($categories as $category) {
            $this->flattenCategories($category, $flattened);
        }


        return $flattened;
    }

    function flattenCategories($category, &$flattened) {

        if (isset($category['children']) && is_array($category['children'])) {
            $c = ['nazwa' => $category['nazwa']];
            $children = [];
            foreach ($category['children'] as $child) {
                $children[] = ['nazwa' => $child['nazwa'], 'id' => $child['id']];
            }
            //sort children by name
            usort($children, function($a, $b) {
                return strcmp($a['nazwa'], $b['nazwa']);
            });
            $c['children'] = $children;
            $flattened[$category['id']] = $c;

            foreach ($category['children'] as $child) {
                $this->flattenCategories($child, $flattened);
            }
        }        
    }

    
    
}