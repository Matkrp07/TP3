
<?php

require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

// Création du repository
$repository = new InMemoryTicketRepository();

// Création d'un demandeur
$user = new Client(1, 'Martin', 'Sophie', 'sophie.martin@example.fr');

// Création de trois tickets
$ticket1 = new Ticket(1, 'Ordinateur en panne', 'Le PC ne démarre plus.', $user);
$ticket2 = new Ticket(2, 'Problème réseau', 'Le Wi-Fi ne fonctionne plus.', $user);
$ticket3 = new Ticket(3, 'Installation logiciel', 'Installer un logiciel.', $user);

// TEST 1 : enregistrer un premier ticket
$repository->save($ticket1);
assert($repository->findById(1) === $ticket1);

// TEST 2 : vérifier sa présence
echo "Test 1 et 2 : premier ticket enregistré et retrouvé." . PHP_EOL;

// TEST 3 : enregistrer deux autres tickets
$repository->save($ticket2);
$repository->save($ticket3);

// TEST 4 : vérifier qu'il y a trois tickets
assert(count($repository->findAll()) === 3);
echo "Test 3 et 4 : trois tickets enregistrés." . PHP_EOL;

// TEST 5 : rechercher un identifiant inexistant
assert($repository->findById(99) === null);
echo "Test 5 : identifiant inexistant retourne null." . PHP_EOL;

// TEST 6 : supprimer un ticket existant
assert($repository->delete(2) === true);

// TEST 7 : vérifier qu'il n'existe plus
assert($repository->findById(2) === null);
echo "Test 6 et 7 : ticket supprimé avec succès." . PHP_EOL;

// TEST 8 : supprimer un identifiant inexistant
assert($repository->delete(99) === false);
echo "Test 8 : suppression impossible, résultat false." . PHP_EOL;

echo PHP_EOL . "Tous les tests sont terminés !" . PHP_EOL;
