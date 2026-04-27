<?php
// <!-- Utilizza i principi di OOP ed Ereditarieta' per creare una struttura a classi come la seguente:
// +-|Continent
// +-----------|Country
// +--------------------|Region
// +---------------------------|Province
// +------------------------------------|City
// +------------------------------------------|Street
// Ogni classe avra' un attributo public del tipo:
// $nameContinent:
// $nameCountry;
// $nameRegion;
// $nameProvince;
// $nameCity;
// $nameStreet;
// La prima classe genitore avra' la seguente struttura:
// class Continent
// {
// public $nameContinent;
// public function __construct($continent)
// {
// $this->nameContinent = $continent;
// }
// }
// Istanzia un nuovo oggetto $myLocation, per poi richiamare un metodo chiamato getMyCurrentLocation() che stampi a schermo la seguente frase: “Mi trovo in Europa, Italia, Puglia, Ba, Bari, Strada San Giorgio Martire 2D“ -->


class Continent
{
public $nameContinent;
public function __construct($continent)
{
$this->nameContinent = $continent;
}
}

Class Country extends Continent{
    public $paese;
    public function __construct($continent,$_paese){
        parent:: __construct($continent);
        $this->paese=$_paese;
    }
}

Class Region extends Country{
    public $Regione;
    public function __construct($continent,$paese,$Regione){
        parent:: __construct($continent,$paese);
        $this->Regione=$Regione;
    }
}

Class Province extends Region{
    public $Provincia;
    public function __construct($continent,$paese,$Regione,$Provincia){
        parent:: __construct($continent,$paese,$Regione);
        $this->Provincia=$Provincia;
    }
}

Class City extends Province{
    public $City;
    public function __construct($continent,$paese,$Regione,$Provincia,$City){
        parent:: __construct($continent,$paese,$Regione,$Provincia);
        $this->City=$City;
    }
}

Class Street extends City{
    public $Street;
    public function __construct($continent,$paese,$Regione,$Provincia,$City,$Street){
        parent:: __construct($continent,$paese,$Regione,$Provincia,$City);
        $this->Street=$Street;
    }

    public function geyMyCurrentLocation(){
        echo "Mi trovo in $this->nameContinent, $this->paese, $this->Regione, $this->Provincia, $this->City, $this->Street \n ";
    }
}

// Istanzia un nuovo oggetto $myLocation, per poi richiamare un metodo chiamato getMyCurrentLocation() che stampi a schermo la seguente frase: “Mi trovo in Europa, Italia, Puglia, Ba, Bari, Strada San Giorgio Martire 2D“//.

$myLocation= new Street("Europa","Italia","Puglia","Ba","Bari","Strada San Giorgio Martire 2D");
$myLocation->geyMyCurrentLocation();