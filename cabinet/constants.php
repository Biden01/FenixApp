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
$milestone    = [0, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
// Rank personal invite volume requirements (per leg, since last rank)
$milestoneRef = [0,  100,  300,   700,   1500,  2500,  4500,   8500,   16500,   32500,   64500,   128500];

// Binary weekly payout limits [rank][status]
$limits = array();
$limits[] = array(0, 12.5, 20, 22.5, 30);
$limits[] = array(0, 25, 30, 45, 60);
$limits[] = array(0, 37.5, 50, 75, 125);
$limits[] = array(0, 50, 75, 100, 250);
$limits[] = array(0, 75, 100, 150, 500);
$limits[] = array(0, 100, 125, 200, 875);
$limits[] = array(0, 125, 150, 250, 1000);
$limits[] = array(0, 150, 175, 375, 2250);
$limits[] = array(0, 175, 200, 500, 3000);
$limits[] = array(0, 200, 250, 750, 3750);
$limits[] = array(0, 250, 500, 1250, 4500);
$limits[] = array(0, 500, 1250, 2500, 5000);
$limits[] = array(0, 1000, 2500, 5000, 10000);

$types = ['Клиент', 'Лидер'];
$statuses = ['Partner', 'Start', 'Standard', 'Business', 'VIP'];
$rangs    = ['', 'Manager', 'Director', 'Silver Director', 'Gold Director', 'Diamond Director', 'President', 'Consul', 'Silver Consul', 'Gold Consul', 'Diamond', 'Gold Diamond'];

// personal invite count requirements (per leg) per rank
$minPersonalLeft  = [0, 2, 6, 6, 6, 6, 6, 6, 6, 6, 6, 6];
$minPersonalRight = [0, 2, 6, 6, 6, 6, 6, 6, 6, 6, 6, 6];
?>
