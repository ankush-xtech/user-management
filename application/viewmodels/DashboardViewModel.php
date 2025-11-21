<?php 


class DashboardViewModel{
    private $stats;
    

    public function __construct(array $stats){
   
        $this->stats = $stats;
    }

    public function totalUsers(){
        return $this->stats['total_users'] ?? 0 ;
    }

    public function count_active_users(){
        return $this->stats['active_users'] ?? 0  ;
    }

     public function activeUsersLabel()
    {
        return number_format($this->activeUsers());
    }
}


?>