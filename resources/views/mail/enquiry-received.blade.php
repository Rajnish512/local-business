New enquiry from the website

Name: {{ $enquiry->name }}
Email: {{ $enquiry->email }}
Phone: {{ $enquiry->phone ?: '-' }}
Service: {{ $enquiry->service?->title ?: '-' }}

{{ $enquiry->message }}

View all enquiries: {{ url('/admin/enquiries/'.$enquiry->id) }}
