
<?php

    $users  = require_once "data/users.php";
    require_once "utils/User.php";
    require_once "utils/Validator.php";

    include_once  "utils/helpers.php";
    

    // use -- alias
    use utils\User;
    use utils\Validator as UserValidator;

    //helper function

    Utils\formatOutput("User Management System");

    //object creation

    $validate = new UserValidator();
     
    foreach($users as $user_details)
        {
            //creating user obj using constructor
            
            $user = new User(
                $user_details["username"],
                $user_details["email"],
                $user_details["password"],
            );

            $user -> displayUser();

            echo "Username: ".$validate ->validateUsername($user->username)."<br>";
            echo "Email: ".$validate ->validateEmail($user->email)."<br>";
            echo "Password: ".$validate ->validatePassword($user->password)."<br>";


            //helper function

            Utils\divider();
        }
?>