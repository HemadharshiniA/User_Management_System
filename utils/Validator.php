<?php
    namespace Utils;

    class Validator
    {
        //simple validation conditions

        public function validateUsername($username)
        {
            if(strlen($username) < 2 )
                {
                    return "Invalid";
                }
            else
            {
                 return "Valid";
            }
        }
        public function validateEmail($email)
        {
            //syntax --> filter_var(variable,filter_type)

             if(filter_var($email,FILTER_VALIDATE_EMAIL))
                {
                    return "Valid";
                }
            else
                {
                    return "Invalid";
                }
        }
        public function validatePassword($password)
        {
             if(strlen($password) >= 8)
                {
                    return "Strong";
                }
            else
                {
                    return "Weak";
                }
        }
    }
?>