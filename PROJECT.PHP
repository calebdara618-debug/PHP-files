<?php
// reads the variables sent via from AT gateway
$sessionid =$_post{"sessionid"};
$servicecode = $_post{"servicecode"};
$phonenumber =$_post{"phonenumber"};
$text =$_post{"text"};

if($text=="")
   { //this is the first request> note how we start the response with CON
    $response ="CON what would you want to check  \n";
    $response =" 1. My Accunt no \n";
    $response = "My phone number  ";
    }else if ($test ==""){
        //business logic for the first level response 
        $response =" CON choose account information you want to view\n";
        $response.="1. Account number end";
        $response.="2. Account balance";
<?<php> </php>

    }else if{
        // business logic for the first level response
        //this is a terainal request. note how we strat with END.
        $response =" END your phone number is ".$phonenumber;

    }else if ($text =="1*1"){
        // this is a second level request where the user selected 1 in the first instance
        $secondnumber = " ACC1001";
        // this is a terminal request. note how we start with END
        $response =" END your account number is".$accountnumber;


    }else if($text="1*2"){
        $balance = " GHC 10,000";
         // this is a terminal request. note how we start with END
         $response =" END your balance is".$balance;

    }
    //echo the response to the API. the response depends on the statement;
    header (" content.type;text/plain");
    echo $response;

?>