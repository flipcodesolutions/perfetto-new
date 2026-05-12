<h2>New Contact Form Submission</h2>

<p><strong>Name:</strong> {{ $name }}</p>
<p><strong>Email:</strong> {{ $email }}</p>
<p><strong>Phone:</strong> {{ $phone }}</p>
<p><strong>Subject:</strong> {{ $subjectLine }}</p>
<p><strong>Message:</strong></p>
<p>{!! nl2br(e($messageBody)) !!}</p>
