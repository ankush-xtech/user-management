<?php 


class userViewModel{
    private $user;

    public function __construct(array $user){
        $this->user = $user;
    }

    public function id(){
        return $this->user['id'];
    }

      public function fullName()
    {
        return $this->user['first_name'] . ' ' . $this->user['last_name'];
    }

    public function email()
    {
        return $this->user['email'];
    }

    public function memberSince()
    {
        // format created_at like "10 Nov, 2025"
        return date("d M, Y", strtotime($this->user['created_at']));
    }

    public function age()
    {
        $dob = new DateTime($this->user['dob']);
        $today = new DateTime('today');
        return $dob->diff($today)->y;
    }

    public function raw()
    {
        // if you need the original array (optional)
        return $this->user;
    }

    public function toArray()
    {
        return [
            'id'            => $this->id(),
            'full_name'     => $this->fullName(),
            'email'         => $this->email(),
            'age'           => $this->age(),
            'member_since'  => $this->memberSince(),
        ];
    }

}


// <?php

// class UserViewModel {

//     // just declare the property, don't assign $user here
//     private $user;

//     // $user is passed in when we create the object
//     public function __construct(array $user)
//     {
//         $this->user = $user;
//     }

//     public function id()
//     {
//         return $this->user['id'] ?? null;
//     }

//     public function fullName()
//     {
//         return ($this->user['first_name'] ?? '') . ' ' . ($this->user['last_name'] ?? '');
//     }

//     public function email()
//     {
//         return $this->user['email'] ?? '';
//     }

//     public function memberSince()
//     {
//         if (empty($this->user['created_at'])) {
//             return '';
//         }
//         return date("d M, Y", strtotime($this->user['created_at']));
//     }

//     public function age()
//     {
//         if (empty($this->user['dob'])) {
//             return null;
//         }

//         $dob = new DateTime($this->user['dob']);
//         $today = new DateTime('today');
//         return $dob->diff($today)->y;
//     }

//     // optional: if you ever need raw array
//     public function raw()
//     {
//         return $this->user;
//     }
// }