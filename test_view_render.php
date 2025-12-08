<?php
/**
 * Direct test of admin tickets page rendering
 */

// Start session
session_start();

// Simulate admin login
$_SESSION['user_id'] = 1;
$_SESSION['user_role'] = 'admin';
$_SESSION['user_name'] = 'Admin Kullanıcı';

// Include necessary files
require_once __DIR__ . '/app/Database.php';
require_once __DIR__ . '/app/Models/Model.php';
require_once __DIR__ . '/app/Models/Ticket.php';
require_once __DIR__ . '/app/Models/Category.php';
require_once __DIR__ . '/app/Models/User.php';
require_once __DIR__ . '/app/Models/Block.php';

echo "Testing Admin Tickets Page Rendering...\n\n";

try {
    // Simulate controller logic
    $filters = [];
    
    $tickets = Ticket::getFiltered(array_filter($filters), 50) ?? [];
    $categories = Category::getActiveCategories() ?? [];
    $staffMembers = User::getActiveStaffMembers() ?? [];
    $blocks = Block::getActiveBlocks() ?? [];
    
    echo "Data loaded successfully:\n";
    echo "  Tickets: " . count($tickets) . "\n";
    echo "  Categories: " . count($categories) . "\n";
    echo "  Staff Members: " . count($staffMembers) . "\n";
    echo "  Blocks: " . count($blocks) . "\n\n";
    
    // Try to render the view
    $pageTitle = 'Talepler';
    
    // Capture output
    ob_start();
    
    // Include the view
    include __DIR__ . '/resources/views/admin/tickets/index.php';
    
    $output = ob_get_clean();
    
    // Check for PHP errors in output
    if (strpos($output, 'Fatal error') !== false || 
        strpos($output, 'Warning') !== false || 
        strpos($output, 'Notice') !== false) {
        echo "✗ PHP errors detected in view:\n";
        echo substr($output, 0, 1000) . "\n";
    } else {
        echo "✓ View rendered successfully!\n";
        echo "  Output length: " . strlen($output) . " bytes\n";
        
        // Check for expected content
        $checks = [
            'Talep No' => strpos($output, 'Talep No') !== false,
            'Talep listesi table' => strpos($output, '<table') !== false,
            'Filter form' => strpos($output, 'form method="GET"') !== false,
            'Category select' => strpos($output, 'name="category_id"') !== false,
        ];
        
        echo "\n  Content checks:\n";
        foreach ($checks as $name => $result) {
            echo "    " . ($result ? '✓' : '✗') . " $name\n";
        }
        
        // Check if tickets are displayed
        if (count($tickets) > 0 && strpos($output, 'T-0000') !== false) {
            echo "    ✓ Tickets are displayed with numbers\n";
        }
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "  Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\nTest completed.\n";
