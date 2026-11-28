<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

// TODO: implement the form handling here.
function read_post_string(string $key): string
{
    $raw = $_POST[$key] ?? '';
    return is_string($raw) ? $raw : '';
}

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


$values = [
    'name' => '',
    'email' => '',
    'message' => '',
];

$errors = [
    'name' => '',
    'email' => '',
    'message' => '',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $values['name'] = read_post_string('name');
    $values['email'] = read_post_string('email');
    $values['message'] = read_post_string('message');

    $trimmedName = trim($values['name']);
    $trimmedEmail = trim($values['email']);
    $trimmedMessage = trim($values['message']);

    if (!validate_required($trimmedName)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($trimmedName, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($trimmedEmail)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($trimmedEmail)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($trimmedMessage)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($trimmedMessage, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    $hasErrors = $errors['name'] !== '' || $errors['email'] !== '' || $errors['message'] !== '';

    if (!$hasErrors) {
        header('Location: success.php', true, 303);
        exit;
    }

    http_response_code(200);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <!-- TODO: render the form, inline errors, and repopulated values -->
  <form method="post" action="index.php" novalidate>
    <label>Name 
      <input type="text" name="name" value="<?= escape_html($values['name']) ?>">
    </label>
      <?php if ($errors['name'] !== ''): ?>
      <div><?= escape_html($errors['name']) ?></div>
      <?php endif; ?>
    <br>
    <label>Email 
      <input type="email" name="email" value="<?= escape_html($values['email']) ?>">
    </label>
    <?php if ($errors['email'] !== ''): ?>
    <div><?= escape_html($errors['email']) ?></div>
    <?php endif; ?>
    <br>
    <label>Message 
      <textarea name="message"> <?= escape_html($values['message']) ?> </textarea>
    </label>
    <?php if ($errors['message'] !== ''): ?>
    <div><?= escape_html($errors['message']) ?></div>
    <?php endif; ?>
    <br>
    <button type="submit">Send</button>
  </form>
</body>
</html>
