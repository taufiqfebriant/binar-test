<!DOCTYPE html>
<html>
<head>
    <title>New User Notification</title>
</head>
<body>
    <h1>New User Registered</h1>
    <p>A new user has registered on the platform.</p>
    <p><strong>Name:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
</body>
</html>
