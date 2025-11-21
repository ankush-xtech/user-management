<h1>Admin Dashboard</h1>

<p>Welcome, <?php echo $user_name; ?> (<?php echo ucfirst($role); ?>)</p>


<h3>Some App Stats</h3>
<ul>
    <li>Total  Users: <?php echo $dashboard->totalUsers(); ?></li>
    <li>Active Users: <?php echo $dashboard->count_active_users(); ?></li>
</ul>

