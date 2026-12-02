<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Project Inquiry — ProWave Technologies</title>
</head>
<body style="font-family: Arial, sans-serif; color: #081427; line-height: 1.6; padding: 20px;">
    <h2 style="margin-bottom: 12px;">New Project Inquiry Received</h2>
    <p><strong>Full Name:</strong> {{ $inquiry->full_name }}</p>
    <p><strong>Email:</strong> {{ $inquiry->email }}</p>
    <p><strong>Phone:</strong> {{ $inquiry->phone }}</p>
    @if ($inquiry->company_name)
        <p><strong>Company:</strong> {{ $inquiry->company_name }}</p>
    @endif
    <p><strong>Service Required:</strong> {{ $inquiry->required_service }}</p>
    @if ($inquiry->budget)
        <p><strong>Project Budget:</strong> {{ $inquiry->budget }}</p>
    @endif
    <p><strong>Project Description:</strong></p>
    <p style="background: #f8fafc; padding: 12px; border: 1px solid #e2e8f0; border-radius: 6px;">{{ $inquiry->project_description }}</p>
    <p style="color: #64748b; font-size: 12px;">Submitted at {{ $inquiry->submitted_at?->toDateTimeString() }}</p>
</body>
</html>
