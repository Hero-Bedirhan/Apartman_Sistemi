<?php
/**
 * Test script to check tickets page data
 */

require_once __DIR__ . '/app/Database.php';
require_once __DIR__ . '/app/Models/Model.php';
require_once __DIR__ . '/app/Models/Ticket.php';
require_once __DIR__ . '/app/Models/Category.php';
require_once __DIR__ . '/app/Models/User.php';
require_once __DIR__ . '/app/Models/Block.php';

echo "Testing Admin Tickets Page Components...\n\n";

// Test database connection
try {
    $db = Database::getInstance();
    echo "✓ Database connection OK\n";
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

// Test categories
try {
    $categories = Category::getActiveCategories();
    echo "✓ Categories: " . count($categories) . " found\n";
    if (empty($categories)) {
        echo "  Warning: No categories found\n";
    }
} catch (Exception $e) {
    echo "✗ Categories failed: " . $e->getMessage() . "\n";
}

// Test staff members
try {
    $staffMembers = User::getActiveStaffMembers();
    echo "✓ Staff Members: " . count($staffMembers) . " found\n";
    if (empty($staffMembers)) {
        echo "  Warning: No staff members found\n";
    }
} catch (Exception $e) {
    echo "✗ Staff Members failed: " . $e->getMessage() . "\n";
}

// Test blocks
try {
    $blocks = Block::getActiveBlocks();
    echo "✓ Blocks: " . count($blocks) . " found\n";
    if (empty($blocks)) {
        echo "  Warning: No blocks found\n";
    }
} catch (Exception $e) {
    echo "✗ Blocks failed: " . $e->getMessage() . "\n";
}

// Test tickets
try {
    $tickets = Ticket::getFiltered([], 50);
    echo "✓ Tickets: " . count($tickets) . " found\n";
    
    if (!empty($tickets)) {
        echo "\nSample ticket data:\n";
        $ticket = $tickets[0];
        echo "  ID: " . ($ticket['id'] ?? 'N/A') . "\n";
        echo "  Ticket Number: " . ($ticket['ticket_number'] ?? 'N/A') . "\n";
        echo "  Title: " . ($ticket['title'] ?? 'N/A') . "\n";
        echo "  Status: " . ($ticket['status'] ?? 'N/A') . "\n";
        echo "  Priority: " . ($ticket['priority'] ?? 'N/A') . "\n";
        echo "  User Name: " . ($ticket['user_name'] ?? 'N/A') . "\n";
        echo "  Category Name: " . ($ticket['category_name'] ?? 'N/A') . "\n";
        echo "  Block Name: " . ($ticket['block_name'] ?? 'N/A') . "\n";
        echo "  Apartment Number: " . ($ticket['apartment_number'] ?? 'N/A') . "\n";
        echo "  Assigned Name: " . ($ticket['assigned_name'] ?? 'N/A') . "\n";
        echo "  Created At: " . ($ticket['created_at'] ?? 'N/A') . "\n";
        
        echo "\n  Available fields: " . implode(', ', array_keys($ticket)) . "\n";
    }
} catch (Exception $e) {
    echo "✗ Tickets failed: " . $e->getMessage() . "\n";
    echo "  Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\nTest completed.\n";
