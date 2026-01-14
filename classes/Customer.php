<?php //Pineda, Angel Raphaelle S. - WD 201
class Customer //Step #2
{
    public string $forename;
    public string $surname;
    public string $email;
    public string $password;
    public array $accounts; //The new $accounts property holds an array of objects; each object represents one of the customer's accounts.



    public function __construct(string $forename, string $surname, string $email, string $password, array $accounts) //Step #3 & 4
    {
        $this->forename = $forename;
        $this->surname = $surname;
        $this->email = $email;
        $this->password = $password;
        $this->accounts = $accounts;

    }

    public function getFullName():string //Step #5 
    {
        return trim($this->forename . " " . $this->surname);
    }
}


?>