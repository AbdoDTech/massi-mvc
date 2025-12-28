<?php
function checkClientInfo($name, $phone, $car, $regestration, $kilometr){
    if(empty($name)){
        $cheks['msg'] = 'SVP Entre le nom de client';
        $cheks['status'] = 1;
    }elseif(empty($phone)){
        $cheks['msg'] = 'SVP Entre numero telephone';
        $cheks['status'] = 2;
    }if(empty($car)){
        $cheks['msg'] = 'SVP Entre le nom de voiture';
        $cheks['status'] = 3;
    }elseif(empty($regestration)){
        $cheks['msg'] = 'SVP Entre L\'imatriculation du voiture';
        $cheks['status'] = 4;
    }elseif(empty($kilometr)){
        $cheks['msg'] = 'SVP Entre le kilometrage';
        $cheks['status'] = 5;
    }else{
        $cheks['status'] = 0;
    }
    return $cheks;
}

/* Check if Name exist */
function checkArticle(){
    $condition = "WHERE `id` = '$this->id'";
    $result = $this->select('id', 'articles', 'rowCount', $condition);
    return $result;
}

?>