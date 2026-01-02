<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Contact Messages - Admin Panel</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #28a745;
            --primary-green-dark: #218838;
            --primary-green-light: #5cb85c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
        }

        .top-navbar {
            background: linear-gradient(135deg, #32CD32 0%, #228B22 100%);
            padding: 1rem 2rem;
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-navbar h3 {
            margin: 0;
            font-weight: 600;
        }

        .top-navbar .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .top-navbar .btn-back {
            background-color: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid white;
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .top-navbar .btn-back:hover {
            background-color: white;
            color: #228B22;
        }

        .contact-list-section {
            max-width: 95%;
            margin: 30px auto;
            padding: 2rem;
            background: linear-gradient(135deg, #f8fff8 0%, #ffffff 100%);
            box-shadow: 0 8px 24px rgba(34, 139, 34, 0.1);
            border-radius: 15px;
            border: 2px solid #90EE90;
            min-height: calc(100vh - 120px);
        }

        .contact-header h2 {
            font-size: 28px;
            color: #228B22;
            font-weight: 600;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #90EE90;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .contact-badge {
            background: linear-gradient(135deg, #32CD32 0%, #228B22 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 500;
        }

        .alert-success-custom {
            background: linear-gradient(135deg, #90EE90 0%, #32CD32 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .alert-success-custom .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            opacity: 0.8;
        }

        .alert-success-custom .close-btn:hover {
            opacity: 1;
        }

        .contact-table-wrapper {
            overflow-x: auto;
            background-color: white;
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .contact-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            min-width: 900px;
        }

        .contact-table th,
        .contact-table td {
            border: 1px solid #90EE90;
            padding: 12px 16px;
            text-align: center;
            color: #2d5016;
            vertical-align: middle;
        }

        .contact-table thead {
            background: linear-gradient(135deg, #32CD32 0%, #228B22 100%);
            color: white;
        }

        .contact-table thead th {
            color: white;
            font-weight: 600;
            border-color: #228B22;
        }

        .contact-table tbody tr {
            background-color: white;
            transition: all 0.3s ease;
        }

        .contact-table tbody tr:nth-child(even) {
            background-color: #f9fff9;
        }

        .contact-table tbody tr:hover {
            background-color: #e8f5e9;
            transform: scale(1.005);
            box-shadow: 0 2px 8px rgba(34, 139, 34, 0.1);
        }

        .contact-table tbody tr.unread-row {
            background-color: #e3f2fd;
            font-weight: 500;
        }

        .contact-table tbody tr.unread-row:hover {
            background-color: #bbdefb;
        }

        .badge-new {
            background-color: #32CD32;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 6px;
        }

        .badge-status {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-read {
            background-color: #90EE90;
            color: #228B22;
        }

        .badge-unread {
            background-color: #FFD700;
            color: #8B6508;
        }

        .btn-view {
            background: linear-gradient(135deg, #32CD32 0%, #228B22 100%);
            color: white;
            border: none;
            padding: 6px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 139, 34, 0.3);
            color: white;
        }

        .btn-action {
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            margin: 0 3px;
            transition: all 0.3s ease;
        }

        .btn-read {
            background-color: #90EE90;
            color: #228B22;
        }

        .btn-read:hover {
            background-color: #32CD32;
            color: white;
        }

        .btn-delete {
            background-color: #ff6b6b;
            color: white;
        }

        .btn-delete:hover {
            background-color: #dc3545;
        }

        .modal-header-custom {
            background: linear-gradient(135deg, #32CD32 0%, #228B22 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0;
            border: none;
        }

        .modal-header-custom .close {
            color: white;
            opacity: 1;
            text-shadow: none;
            font-size: 28px;
        }

        .modal-body-custom {
            padding: 2rem;
        }

        .modal-info-row {
            margin-bottom: 1.5rem;
        }

        .modal-info-label {
            color: #228B22;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            font-size: 14px;
        }

        .modal-info-label i {
            margin-right: 8px;
        }

        .modal-info-value {
            padding-left: 28px;
            color: #2d5016;
            font-size: 15px;
        }

        .modal-message-box {
            background-color: #f8fff8;
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid #90EE90;
            margin-top: 1rem;
        }

        .modal-hr {
            border-top: 2px solid #90EE90;
            margin: 1.5rem 0;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            padding: 1rem;
            background-color: white;
            border-radius: 10px;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .pagination-info {
            color: #228B22;
            font-weight: 500;
        }

        .text-muted {
            color: #6c757d !important;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .contact-list-section {
                padding: 1rem;
                margin: 15px auto;
            }

            .contact-header h2 {
                font-size: 20px;
                flex-direction: column;
                gap: 1rem;
            }

            .contact-table {
                font-size: 13px;
            }

            .contact-table th,
            .contact-table td {
                padding: 8px;
            }

            .top-navbar {
                padding: 1rem;
            }

            .top-navbar h3 {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>
    <!-- Top Navigation -->
    <div class="top-navbar">
        <h3><i class="fas fa-envelope mr-2"></i>Contact Messages Management</h3>
        <div class="user-info">
            <span>{{ Auth::user()->name }}</span>
            <a href="/dashboard" class="btn-back">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="contact-list-section">
        <div class="contact-header text-center mb-4">
            <h2>
                <span>All Contact Messages</span>
                <span class="contact-badge">Total: {{ $contacts->total() }}</span>
            </h2>
        </div>

        @if(session('success'))
        <div class="alert-success-custom" id="successAlert">
            <div>
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
            <button class="close-btn" onclick="this.parentElement.style.display='none'">
                <span>&times;</span>
            </button>
        </div>
        @endif

        <div class="contact-table-wrapper">
            <table class="contact-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                    <tr class="{{ $contact->is_read ? '' : 'unread-row' }}">
                        <td>{{ $contact->id }}</td>
                        <td>
                            <strong>{{ $contact->name }}</strong>
                            @if(!$contact->is_read)
                                <span class="badge-new">New</span>
                            @endif
                        </td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->phone ?? 'N/A' }}</td>
                        <td>{{ Str::limit($contact->subject ?? 'N/A', 20) }}</td>
                        <td>
                            <button type="button" class="btn-view" data-toggle="modal" data-target="#messageModal{{ $contact->id }}">
                                <i class="fas fa-eye mr-1"></i> View
                            </button>
                        </td>
                        <td>
                            {{ $contact->created_at->format('M d, Y') }}<br>
                            <small style="color: #6c757d;">{{ $contact->created_at->format('h:i A') }}</small>
                        </td>
                        <td>
                            @if($contact->is_read)
                                <span class="badge-status badge-read">Read</span>
                            @else
                                <span class="badge-status badge-unread">Unread</span>
                            @endif
                        </td>
                        <td>
                            @if(!$contact->is_read)
                            <form action="{{ route('contact.read', $contact->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn-action btn-read" title="Mark as Read">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            @endif
                            
                            <form action="{{ route('contact.delete', $contact->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this contact?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Message Modal -->
                    <div class="modal fade" id="messageModal{{ $contact->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header modal-header-custom">
                                    <h5 class="modal-title">
                                        <i class="fas fa-envelope mr-2"></i>Message from {{ $contact->name }}
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body modal-body-custom">
                                    <div class="row">
                                        <div class="col-md-6 modal-info-row">
                                            <p class="modal-info-label">
                                                <i class="fas fa-user"></i>Name:
                                            </p>
                                            <p class="modal-info-value">{{ $contact->name }}</p>
                                        </div>
                                        <div class="col-md-6 modal-info-row">
                                            <p class="modal-info-label">
                                                <i class="fas fa-envelope"></i>Email:
                                            </p>
                                            <p class="modal-info-value">{{ $contact->email }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        @if($contact->phone)
                                        <div class="col-md-6 modal-info-row">
                                            <p class="modal-info-label">
                                                <i class="fas fa-phone"></i>Phone:
                                            </p>
                                            <p class="modal-info-value">{{ $contact->phone }}</p>
                                        </div>
                                        @endif
                                        <div class="col-md-{{ $contact->phone ? '6' : '12' }} modal-info-row">
                                            <p class="modal-info-label">
                                                <i class="fas fa-calendar"></i>Date:
                                            </p>
                                            <p class="modal-info-value">{{ $contact->created_at->format('F d, Y \a\t h:i A') }}</p>
                                        </div>
                                    </div>
                                    
                                    @if($contact->subject)
                                    <div class="modal-info-row">
                                        <p class="modal-info-label">
                                            <i class="fas fa-tag"></i>Subject:
                                        </p>
                                        <p class="modal-info-value">{{ $contact->subject }}</p>
                                    </div>
                                    @endif
                                    
                                    <hr class="modal-hr">
                                    
                                    <div>
                                        <p class="modal-info-label">
                                            <i class="fas fa-comment"></i>Message:
                                        </p>
                                        <div class="modal-message-box">
                                            <p style="margin: 0;">{{ $contact->message }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    @if(!$contact->is_read)
                                    <form action="{{ route('contact.read', $contact->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-action btn-read" style="padding: 8px 20px;">
                                            <i class="fas fa-check mr-1"></i> Mark as Read
                                        </button>
                                    </form>
                                    @endif
                                    <button type="button" class="btn-action" data-dismiss="modal" style="background-color: #6c757d; color: white; padding: 8px 20px;">
                                        <i class="fas fa-times mr-1"></i> Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted" style="padding: 3rem;">
                            <i class="fas fa-inbox" style="font-size: 48px; color: #90EE90; display: block; margin-bottom: 1rem;"></i>
                            <p style="margin: 0;">No contact messages yet.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing {{ $contacts->firstItem() ?? 0 }} to {{ $contacts->lastItem() ?? 0 }} of {{ $contacts->total() }} entries
            </div>
            <div>
                {{ $contacts->links() }}
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-dismiss success alert after 3 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('#successAlert').fadeOut('slow');
            }, 3000);
        });
    </script>
</body>
</html>