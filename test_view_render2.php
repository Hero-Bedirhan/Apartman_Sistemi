<?php
/**
 * Better test of admin tickets page rendering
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
    
    // Set up error handling
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    
    $errors = [];
    set_error_handler(function($errno, $errstr, $errfile, $errline) use (&$errors) {
        $errors[] = [
            'type' => $errno,
            'message' => $errstr,
            'file' => $errfile,
            'line' => $errline
        ];
    });
    
    // Try to render the view
    $pageTitle = 'Talepler';
    
    // Capture output
    ob_start();
    
    // Include the view
    include __DIR__ . '/resources/views/admin/tickets/index.php';
    
    $output = ob_get_clean();
    
    restore_error_handler();
    
    // Check for actual PHP errors
    if (count($errors) > 0) {
        echo "✗ PHP errors detected:\n";
        foreach ($errors as $error) {
            echo "  - " . $error['message'] . " in " . basename($error['file']) . ":" . $error['line'] . "\n";
        }
    } else {
        echo "✓ No PHP errors!\n";
    }
    
    echo "\n✓ View rendered successfully!\n";
    echo "  Output length: " . strlen($output) . " bytes\n";
    
    // Check for expected content
    $checks = [
        'Talep No header' => strpos($output, 'Talep No') !== false,
        'Table element' => strpos($output, '<table') !== false,
        'Filter form' => strpos($output, 'form method="GET"') !== false,
        'Category select' => strpos($output, 'name="category_id"') !== false,
        'Status select' => strpos($output, 'name="status"') !== false,
        'Priority select' => strpos($output, 'name="priority"') !== false,
    ];
    
    echo "\n  Content checks:\n";
    foreach ($checks as $name => $result) {
        echo "    " . ($result ? '✓' : '✗') . " $name\n";
    }
    
    // Check if tickets are displayed
    if (count($tickets) > 0) {
        $hasTicketNumbers = strpos($output, 'T-0000') !== false;
        $hasTicketTable = strpos($output, '<tbody>') !== false;
        echo "    " . ($hasTicketNumbers ? '✓' : '✗') . " Ticket numbers displayed\n";
        echo "    " . ($hasTicketTable ? '✓' : '✗') . " Ticket table body\n";
        
        // Save a portion of the output for inspection
        file_put_contents('/tmp/tickets_output_sample.html', substr($output, 0, 5000));
        echo "\n  Sample output saved to /tmp/tickets_output_sample.html\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "  Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\nTest completed.\n";
