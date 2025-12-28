<?php
/*

Class & Object 
- Class Is a Block Of Code u Can Use Any Where
- Object Is a Member In The Main App
- Class Has Properties & Methods
- Variable Inside Class = Properties
- Function Inside Class = Method
- [Public, Private, Protected] = Visibility Markers
- [ -> ] = Object Operator
- [ :: ] = Scoop Resolution Operatur
- [ $this ] = Pseudo Variable [ Refer To Object Propertie]
- [ self ] = 
- Encapsulation = Protect Your Code
- Private = use Method To Edit
- Inheritance = extends, class NewClassName extends MainClassName{}
 

*/

class AppleDevice {
	
	//properties
	public $ram = '1GB';
	public $inch = '4 Inch';
	public $space = '16GB';
	public $color = 'Silver';
	public $owner;

	//Constants
	const OWNERNAME = 5;

	//Method
	public function getSpecification() {

		if(strlen($this->owner) < self::OWNERNAME) {

			echo 'This Iphone Ram Is  ' . $this->ram . '<br>';

		} else {

			echo 'hey';

		}
	}

}

$iphone6plus = new AppleDevice();
$iphone6plus->ram = '2GB';
$iphone6plus->inch = '8 Inch';
$iphone6plus->space = '32GB';
$iphone6plus->color = 'Gold';
$iphone6plus->owner = 'massssss';
$iphone6plus->getSpecification();

$iphone7plus = new AppleDevice();
$iphone7plus->ram = '4GB';
$iphone7plus->inch = '10 Inch';
$iphone7plus->space = '64GB';
$iphone7plus->color = 'Pnik';
$iphone6plus->owner = 'massi';
$iphone7plus->getSpecification();