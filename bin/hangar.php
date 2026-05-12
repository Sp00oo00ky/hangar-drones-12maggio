<?php

declare(strict_types=1);

use App\Drone;
use App\Hangar;

require __DIR__ . '/../vendor/autoload.php';

$hangar = new Hangar(capacity: 4);

// Seed drones
foreach (['D1', 'D2', 'D3'] as $id) {
    $hangar->addDrone(new Drone($id));
}

echo "Hangar CLI\n";
echo "Slots capacity: {$hangar->capacity()}\n";
echo "Rule: every landing drone goes to maintenance.\n";
echo "Docked: {$hangar->dockedCount()}\n\n";

// Launch two drones
$d1 = $hangar->launchDrone();
$d2 = $hangar->launchDrone();

echo "Launched drones: {$d1->id()}, {$d2->id()}\n";
echo "Docked now: {$hangar->dockedCount()}\n";
echo "In flight now: {$hangar->inFlightCount()}\n\n";

// Land them with some flight minutes
$hangar->landDrone($d1, 240);
$hangar->landDrone($d2, 90);

echo "Landed drones with flights (240min, 90min)\n";
echo "Docked: {$hangar->dockedCount()}\n";
echo "Maintenance: {$hangar->maintenanceCount()}\n";

// Finish maintenance for one drone
$hangar->releaseFromMaintenance($d1->id());
echo "\nReleased {$d1->id()} from maintenance\n";
echo "Docked: {$hangar->dockedCount()}\n";
echo "Maintenance: {$hangar->maintenanceCount()}\n";

// Retire the remaining maintenance drone
$hangar->retireDrone($d2->id());
echo "\nRetired {$d2->id()} from maintenance\n";
echo "Docked: {$hangar->dockedCount()}\n";
echo "Maintenance: {$hangar->maintenanceCount()}\n";
echo "Retired: {$hangar->retiredCount()}\n";

echo "Docked IDs: " . implode(', ', $hangar->dockedDroneIds()) . "\n";
if ($hangar->maintenanceCount() > 0) {
    echo "Maintenance IDs: " . implode(', ', $hangar->maintenanceDroneIds()) . "\n";
}
if ($hangar->retiredCount() > 0) {
    echo "Retired IDs: " . implode(', ', $hangar->retiredDroneIds()) . "\n";
}



$hangar2 = new Hangar(1); // capacity 1

// 1. addDrone(new Drone('D1'))
$hangar2->addDrone(new Drone('Drone1'));

// 2. launchDrone() — returns D1, status in_flight
$drone1 = $hangar2->launchDrone();
echo "Launched: {$drone1->id()}, status: {$drone1->status()}, minutes: {$drone1->flightMinutes()}\n";

// 3. landDrone($d1, 240) — D1 now in maintenance with (expected) 240 minutes
$hangar2->landDrone($drone1, 240);
echo "Landed: {$drone1->id()}, status: {$drone1->status()}, minutes: {$drone1->flightMinutes()}\n";

// 4. releaseFromMaintenance('Drone1') — Drone1 back to docking
$hangar2->releaseFromMaintenance($drone1->id());
echo "Released: {$drone1->id()}, status: {$drone1->status()},minutes: {$drone1->flightMinutes()}\n";

// 5. launchDrone() — D1 flies again
$drone1 = $hangar2->launchDrone();
echo "Launched again: {$drone1->id()}, status: {$drone1->status()}, minutes: {$drone1->flightMinutes()}\n";

// 6. landDrone($d1, 150) — D1 returns
$hangar2->landDrone($drone1, 150);
echo "Landed again: {$drone1->id()}, status: {$drone1->status()}, minutes: {$drone1->flightMinutes()}\n";

echo "Final minutes: {$drone1->flightMinutes()}\n";
