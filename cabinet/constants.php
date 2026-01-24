<?php
// constants.php

$rate = 450;

// QV per status/plan (indexes 1..n)
$qu = [0, 50, 100, 200, 400, 1000, 2000, 3000, 10500, 21000, 750000, 290000, 900000, 30000000, 80000000];

// Binary % per status (same indexes)
$rates = [0, 0.05, 0.08, 0.09, 0.12, 0.12, 0.12, 0, 0, 0, 0, 0, 0, 0];

// Referral bonus % by sponsor status
$bonus_rates = [0, 0.05, 0.10, 0.12, 0.20, 0.20, 0.20, 0, 0, 0, 0, 0];

// Referral bonus % by sponsor status
$bonus_rates_client = [0, 0.01, 0.02, 0.03, 0.05, 0.05, 0.05, 0, 0, 0, 0, 0];

// Referral bonus % by sponsor status
$bonus_rates_client_new = [0, 0.05, 0.06, 0.07, 0.10, 0.10, 0.10, 0, 0, 0, 0, 0];

// Package costs (in your currency)
$amounts = [0, 25200, 50400, 100800, 201600, 0, 0, 0, 0, 0, 0, 0, 0, 0];

// Rank leg volume requirements (per leg)
$milestone    = [0, 900, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
// Rank personal invite volume requirements (per leg, since last rank)
$milestoneRef = [0,   0,  100,  200,   400,   800,  1000,  2000,   4000,    8000,   16000,   32000,   64000];

// Binary weekly payout limits [rank][status] - Partner(0), Start(1), Standard(2), Business(3), VIP(4)
$limits = array();
$limits[] = array(0, 12.5, 20, 22.5, 30);       // Rank 0: No rank
$limits[] = array(0, 12.5, 20, 22.5, 30);       // Rank 1: Partner
$limits[] = array(0, 25, 40, 45, 60);           // Rank 2: Manager
$limits[] = array(0, 37.5, 50, 75, 125);        // Rank 3: Director
$limits[] = array(0, 50, 75, 100, 250);         // Rank 4: Silver
$limits[] = array(0, 75, 100, 150, 500);        // Rank 5: Gold
$limits[] = array(0, 125, 125, 200, 875);       // Rank 6: Diamond
$limits[] = array(0, 150, 150, 250, 1000);      // Rank 7: President
$limits[] = array(0, 175, 175, 375, 2250);      // Rank 8: Consul
$limits[] = array(0, 200, 200, 500, 3000);      // Rank 9: Silver Consul
$limits[] = array(0, 250, 250, 750, 3750);      // Rank 10: Gold Consul Central
$limits[] = array(0, 500, 500, 1250, 4500);     // Rank 11: Diamond Consul
$limits[] = array(0, 1250, 1250, 2500, 5000);   // Rank 12: Gold Diamond

$types = ['Клиент', 'Лидер'];
$statuses = ['Partner', 'Start', 'Standard', 'Business', 'VIP'];
$rangs    = ['', 'Partner', 'Manager', 'Director', 'Silver', 'Gold', 'Diamond', 'President', 'Consul', 'Silver Consul', 'Gold Consul Central', 'Diamond Consul', 'Gold Diamond'];

// personal invite count requirements (per leg) per rank
$minPersonalLeft  = [0, 0, 2, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4];
$minPersonalRight = [0, 0, 2, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4];
?>
