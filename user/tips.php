<?php
require_once '../includes/auth.php';
requireLogin();

$title = 'Emergency Tips';
$page  = 'tips';
include '../includes/user_header.php';

$tips = [
    ['🎒','Emergency Go-Bag','Prepare a bag with: water (3-day supply), non-perishable food, first aid kit, copies of important documents, flashlight, extra batteries, whistle, and cash.'],
    ['⚡','Electrical Safety','Turn off your main power switch during floods. Never touch electrical outlets with wet hands. If wiring gets wet, have it inspected before using it again.'],
    ['🗺','Know Your Evacuation Route','Plan and practice your evacuation route with your family. Know the location of the nearest evacuation center. Never wait for floodwater to rise.'],
    ['📱','Emergency Contacts','Save 911 and MDRRMO Jamindan (0912-345-6789) on your phone. Have a physical list of contacts in your go-bag in case your phone dies.'],
    ['🌊','Flood Safety','Move to higher ground immediately. Do not walk, swim, or drive through flood water. Six inches of fast-moving water can knock you down.'],
    ['🔥','Fire Safety','Crawl low under smoke. Test doors before opening. Never use elevators. Call 911 immediately. Meet at a pre-arranged spot outside.'],
    ['🚗','Road Accident','Do not move injured persons unless there is immediate danger. Turn on hazard lights. Call 911. Keep bystanders back.'],
    ['💊','First Aid Basics','Learn CPR. Keep a first aid kit at home. Know the Heimlich maneuver. For serious injuries, stabilize and wait for professionals.'],
];
?>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;">
<?php foreach ($tips as $i => $tip): ?>
<div class="card" style="margin-bottom:0;display:flex;gap:16px;align-items:flex-start">
    <div style="font-size:2rem;flex-shrink:0"><?= $tip[0] ?></div>
    <div>
        <div style="font-family:'Oswald',sans-serif;font-size:1rem;color:#fff;margin-bottom:6px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px"><?= $tip[1] ?></div>
        <p style="color:var(--muted);font-size:0.9rem;line-height:1.6"><?= $tip[2] ?></p>
    </div>
</div>
<?php endforeach; ?>
</div>

<div class="card" style="margin-top:24px;background:rgba(229,34,34,0.06);border-color:rgba(229,34,34,0.2);text-align:center">
    <div style="font-size:3rem;margin-bottom:12px">🚨</div>
    <div style="font-family:'Oswald',sans-serif;font-size:1.4rem;color:#fff;margin-bottom:8px">In a Life-Threatening Emergency</div>
    <div style="font-family:'Oswald',sans-serif;font-size:3rem;color:var(--red);font-weight:700;margin-bottom:8px">CALL 911</div>
    <div style="color:var(--muted)">Philippine National Police · Bureau of Fire Protection · Emergency Medical Services</div>
</div>

<?php include '../includes/user_footer.php'; ?>
