<?php
class Vertebrates {
    public function __construct() {
        $this->stampa();
    }
    protected function stampa() {
        echo "Sono un animale vertebrato \n";
    }
}
class WarmBlooded extends Vertebrates {
    public function __construct() {
        parent::__construct();
        $this->warm();
    }
    protected function warm() {
        echo "Sono un animale a sangue caldo \n";
    }
}
class ColdBlooded extends Vertebrates {
    public function __construct() {
        parent::__construct();
        $this->cold();
    }
    protected function cold() {
        echo "Sono un animale a sangue freddo \n";
    }
}
class Mammals extends WarmBlooded {
    public function __construct() {
        parent::__construct();
        $this->lion();
    }
    protected function lion() {
        echo "Sono un mammifero \n";
    }
}
class Birds extends WarmBlooded {
    public function __construct() {
        parent::__construct();
        $this->bird();
    }
    protected function bird() {
        echo "Sono un uccello \n";
    }
}
class Fish extends ColdBlooded {
    public function __construct() {
        parent::__construct();
        $this->pokemon();
    }
    protected function pokemon() {
        echo "Sono un pesce \n";
    }
}
class Reptiles extends ColdBlooded {
    public function __construct() {
        parent::__construct();
        $this->snake();
    }
    protected function snake() {
        echo "Sono un serpente \n";
    }
}
class Amphibians extends ColdBlooded {
    public function __construct() {
        parent::__construct();
        $this->frog();
    }
    protected function frog() {
        echo "Sono una rana \n";
    }
}
$rana = new Amphibians();
?>