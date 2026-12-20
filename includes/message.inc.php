<?php
// Messages are saved in the session and shown by header.php on the next page that opens.

// Save a message. Anything that is not a known success message is shown as an error.
function saveMessage($text)
{
    $text = trim(strip_tags(str_replace('</p>', '</p> ', $text)));
    if ($text === '') {
        return false;
    }

    $success = preg_match('/success|^Added new|^Updated available/i', $text) === 1;
    $_SESSION['message'] = ['text' => $text, 'type' => $success ? 'success' : 'error'];
    return $success;
}

// Used by the form handlers: when the handler finishes, go back to a page and show there what was printed
function showMessageOn($page, $successPage = null)
{
    ob_start();
    register_shutdown_function(function () use ($page, $successPage) {
        $output = ob_get_clean();
        if (trim($output) === '') {
            return; // The handler has already redirected
        }
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $success = saveMessage($output);
        if (!$success) {
            // Keep what was typed, except passwords, so the form does not have to be filled in again
            $_SESSION['old'] = array_diff_key($_POST, ['pwd' => '', 'pwdrepeat' => '']);
        }
        header('Location: ../' . ($success && $successPage ? $successPage : $page));
    });
}

// The catalogue page the user came from, including their search and page number
function cataloguePage()
{
    $query = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_QUERY);
    return 'catalogue.php' . ($query ? '?' . $query : '');
}

// The value typed into a field before the form was sent back with an error
function old($field, $default = '')
{
    global $oldInput;
    return htmlspecialchars($oldInput[$field] ?? $default);
}
