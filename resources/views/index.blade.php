@extends('headerfooter')
@section('content')
<style>
    #testimonials .card {
        border-left: 5px solid #0d6efd;
        transition: 0.3s ease;
        background: whitesmoke;
        padding-inline: 5px;
    }

    #testimonials .card:hover {
        transform: scale(1.02);
    }
</style>

<!-- HOME -->
<section id="home" class="slider" data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row">

            <div class="owl-carousel owl-theme">
                <div class="item item-first">
                    <div class="caption">
                        <div class="col-md-offset-1 col-md-10">
                            <h3>Let's make your life happier</h3>
                            <h1>Healthy Living</h1>
                            <a href="#team" class="section-btn btn btn-default smoothScroll">Meet Our Doctors</a>
                        </div>
                    </div>
                </div>

                <div class="item item-second">
                    <div class="caption">
                        <div class="col-md-offset-1 col-md-10">
                            <h3>Aenean luctus lobortis tellus</h3>
                            <h1>New Lifestyle</h1>
                            <a href="#about" class="section-btn btn btn-default btn-gray smoothScroll">More About Us</a>
                        </div>
                    </div>
                </div>

                <div class="item item-third">
                    <div class="caption">
                        <div class="col-md-offset-1 col-md-10">
                            <h3>Pellentesque nec libero nisi</h3>
                            <h1>Your Health Benefits</h1>
                            <a href="#news" class="section-btn btn btn-default btn-blue smoothScroll">Read Stories</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ABOUT -->
<section id="about">
    <div class="container">
        <div class="row">

            <div class="col-md-6 col-sm-6">
                <div class="about-info">
                    <h2 class="wow fadeInUp " data-wow-delay="0.6s">Welcome to <span class="  care">Care</span> <span class=" ggroup">Group</span></h2>
                    <div class="wow fadeInUp " data-wow-delay="0.8s">
                        <p class="colourtxt">CARE Group is dedicated to enhancing the delivery of medical services through the integration of advanced technology and patient-centric solutions.</p>
                        <p class="colourtxt"> With a longstanding presence in the healthcare industry, we strive to provide a seamless platform that connects patients with qualified medical professionals across various specialties. Our objective is to simplify appointment scheduling, improve access to healthcare information, and foster efficient communication between patients and healthcare providers. This initiative reflects our commitment to innovation, excellence, and the continuous improvement of healthcare services.</p>
                    </div>
                    <figure class="profile wow fadeInUp" data-wow-delay="1s">
                        <img src="images/author-image.jpg" class="img-responsive" alt="">
                        <figcaption>
                            <h3>Dr. Neil Jackson</h3>
                            <p>General Principal</p>
                        </figcaption>
                    </figure>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- TEAM -->
<style>
    /* Gold Select Dropdown Styling */
    .gold-select {
        width: 40%;
        padding: 14px 20px;
        margin-bottom: 6%;
        border: 2px solid gold;
        border-radius: 50px;
        background: linear-gradient(145deg, #ebe5e2b2, #000);
        color: black;
        font-size: 16px;
        font-weight: 500;
        background-image:
            linear-gradient(145deg, rgba(255, 255, 255, 0.63), rgba(255, 255, 255, 0));
        background-repeat: no-repeat;
        background-position: right 20px center;
        background-size: 12px;
        box-shadow: inset 0 0 8px rgba(1, 46, 29, 0.3), 0 0 10px rgba(5, 150, 82, 0.3);
        transition: 0.3s;
    }

    .gold-select:hover {
        box-shadow: 0 0 15px gold, inset 0 0 10px rgba(7, 116, 92, 0.5);
    }

    .gold-select:focus {
        outline: none;
        border-color: #124136ff;
        box-shadow: 0 0 20px gold, inset 0 0 10px rgba(19, 80, 70, 0.6);
    }

    /* Team Scroll Container */
    .team-scroll {
        display: flex;
        overflow-x: auto;
        scroll-behavior: smooth;
        gap: 20px;
        padding-bottom: 20px;
    }

    .team-scroll::-webkit-scrollbar {
        height: 10px;
    }

    .team-scroll::-webkit-scrollbar-track {
        background: #e0f2f1;
        border-radius: 10px;
    }

    .team-scroll::-webkit-scrollbar-thumb {
        background: linear-gradient(90deg, #163d39ff, #08c44aff);
        border-radius: 10px;
    }

    /* Team Card Styling */
    .team-thumb {
        flex: 0 0 250px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(3, 136, 96, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .team-thumb:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 16px rgba(10, 71, 23, 0.4);
    }

    .team-thumb img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .team-info {
        text-align: center;
        padding: 15px;
        color: #004d40;
    }

    .team-info h3 {
        margin-bottom: 5px;
        font-size: 18px;
        font-weight: 600;
    }

    .team-info p {
        margin-bottom: 10px;
        color: #00796b;
    }

    .team-contact-info p {
        margin: 5px 0;
        font-size: 14px;
    }

    .team-contact-info i {
        margin-right: 5px;
        color: #00796b;
    }

    .team-contact-info a {
        color: #004d40;
        text-decoration: none;
    }

    .team-contact-info a:hover {
        color: #00897b;
    }

    /* Scroll Buttons */
    .scroll-buttons {
        margin-top: 20px;
    }

    .scroll-buttons button {
        background: #3ff707ff;
        color: white;
        border: none;
        border-radius: 50%;
        padding: 10px 15px;
        font-size: 20px;
        margin: 0 10px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .scroll-buttons button:hover {
        background: #0d61dfff;
    }

    /* Loading Spinner */
    .loading-spinner {
        text-align: center;
        padding: 40px;
        font-size: 18px;
        color: #00796b;
    }

    .loading-spinner i {
        font-size: 48px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* No Doctors Message */
    .no-doctors {
        text-align: center;
        padding: 40px;
        color: #6c757d;
        font-size: 16px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .gold-select {
            width: 80%;
        }

        .team-thumb {
            flex: 0 0 200px;
        }
    }
</style>

<div class="clearfix"></div>
<section id="team" data-stellar-background-ratio="1" style="padding:50px 0; background:#f9f9f9;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="about-info text-center">
                    <h2 class="wow fadeInUp" style="color:black;" data-wow-delay="0.1s">OUR DOCTORS</h2>
                </div>
            </div>

            <div class="clearfix"></div>

            <!-- Dropdown Filter -->
            <div class="doctors text-center mb-4">
                <select id="doctorFilter" class="gold-select">
                    <option value="all">Select specifically</option>
                    <!-- Options will be populated dynamically -->
                </select>
            </div>

            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <i class="fa fa-spinner"></i>
                <p>Loading doctors...</p>
            </div>

            <!-- Scrollable Row -->
            <div class="row team-scroll" id="doctorsList" style="display: none;">
                <!-- Doctors will be populated dynamically -->
            </div>

            <!-- No Doctors Message -->
            <div class="no-doctors" id="noDoctors" style="display: none;">
                <i class="fa fa-user-md" style="font-size: 48px; color: #00796b; margin-bottom: 15px;"></i>
                <p>No doctors available at the moment.</p>
            </div>

            <!-- Scroll Buttons -->
            <div class="scroll-buttons text-center mt-3" id="scrollButtons" style="display: none;">
                <button id="scrollLeft">&lt;</button>
                <button id="scrollRight">&gt;</button>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const doctorsList = document.getElementById('doctorsList');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const noDoctors = document.getElementById('noDoctors');
        const scrollButtons = document.getElementById('scrollButtons');
        const doctorFilter = document.getElementById('doctorFilter');

        // Fetch doctors from the server
        fetch('/get-all-doctors')
            .then(response => response.json())
            .then(doctors => {
                loadingSpinner.style.display = 'none';

                if (doctors.length === 0) {
                    noDoctors.style.display = 'block';
                    return;
                }

                // Show the doctors list and scroll buttons
                doctorsList.style.display = 'flex';
                scrollButtons.style.display = 'block';

                // Populate dropdown filter
                doctors.forEach(doctor => {
                    const option = document.createElement('option');
                    option.value = doctor.name;
                    option.textContent = `${doctor.name} – ${doctor.specialization}`;
                    doctorFilter.appendChild(option);
                });

                // Populate doctors list
                doctors.forEach(doctor => {
                    const doctorCard = createDoctorCard(doctor);
                    doctorsList.appendChild(doctorCard);
                });

                // Initialize scroll and filter functionality
                initializeScrollButtons();
                initializeFilter();
            })
            .catch(error => {
                console.error('Error fetching doctors:', error);
                loadingSpinner.innerHTML = '<p style="color: red;">Error loading doctors. Please try again later.</p>';
            });

        // Create doctor card HTML
        function createDoctorCard(doctor) {
            const card = document.createElement('div');
            card.className = 'team-thumb';
            card.setAttribute('data-name', doctor.name);

            // Determine profile photo URL
            let photoUrl = 'images/default-doctor.jpg'; // Default image
            if (doctor.profile_photo_path) {
                photoUrl = `/storage/${doctor.profile_photo_path}`;
            }

            card.innerHTML = `
            <img src="${photoUrl}" class="img-responsive" alt="${doctor.name}" onerror="this.src='images/default-doctor.jpg'">
            <div class="team-info">
                <h3>${doctor.name}</h3>
                <p>${doctor.specialization || 'General Practitioner'}</p>
                <div class="team-contact-info">
                    <p><i class="fa fa-phone"></i> ${doctor.phone || 'Not provided'}</p>
                    <p><i class="fa fa-envelope-o"></i> <a href="mailto:${doctor.email}">${doctor.email}</a></p>
                </div>
            </div>
        `;

            return card;
        }

        // Initialize scroll buttons
        function initializeScrollButtons() {
            const scrollContainer = document.querySelector('.team-scroll');

            document.getElementById('scrollLeft').onclick = () => {
                scrollContainer.scrollBy({
                    left: -300,
                    behavior: 'smooth'
                });
            };

            document.getElementById('scrollRight').onclick = () => {
                scrollContainer.scrollBy({
                    left: 300,
                    behavior: 'smooth'
                });
            };
        }

        // Initialize filter functionality
        function initializeFilter() {
            const cards = document.querySelectorAll('.team-thumb');

            doctorFilter.addEventListener('change', function() {
                const value = this.value;
                cards.forEach(card => {
                    if (value === 'all' || card.dataset.name === value) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
    });
</script>


<!-- NEWS -->


<!-- COMMON DISEASES -->

<section id="news" data-stellar-background-ratio="2.5">
    <div class="container">
        <div class="row">

            <div class="col-md-12 col-sm-12">
                <!-- SECTION TITLE -->
                <div class="section-title wow fadeInUp" data-wow-delay="0.1s">

                    <h1 id="cd">Common dieases</h2>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <!-- NEWS THUMB -->
                <div class="news-thumb wow fadeInUp" data-wow-delay="0.4s">
                    <a href="">
                        <img src="images/cancerr.webp" class="img-responsive" alt="">
                    </a>
                    <div class="news-info">
                        <center>
                            <h2>Cancer</h4>
                        </center>
                        <hr>
                        <h4><a href="https://www.who.int/activities/preventing-cancer">Preventions</a></h4>
                        <h4><a href="https://www.cancer.org/cancer/understanding-cancer/can-cancer-be-cured.html">Cure</a></h4>


                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <!-- NEWS THUMB -->
                <div class="news-thumb wow fadeInUp" data-wow-delay="0.6s">
                    <a href="/news-details">
                        <img src="images/diabetes.jpg" class="img-responsive" alt="">
                    </a>
                    <div class="news-info">

                        <center>
                            <h2>Diabetes</h3>
                        </center>
                        <hr>
                        <h4><a href="https://www.who.int/news-room/fact-sheets/detail/diabetes">Preventions</a></h4>
                        <h4><a href="https://www.sciencefocus.com/the-human-body/reverse-type-2-diabetes">Cure</a></h4>

                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <!-- NEWS THUMB -->
                <div class="news-thumb wow fadeInUp" data-wow-delay="0.8s">
                    <a href="/news-details">
                        <img src="images/hypertension.jpeg" class="img-responsive" alt="">
                    </a>
                    <div class="news-info">
                        <h2>Hypertension</h2>

                        <hr>
                        <h4><a href="https://www.who.int/news-room/fact-sheets/detail/hypertension">Preventions</a></h4>
                        <h4><a href="https://www.healthline.com/health/high-blood-pressure-hypertension#treatment">Cure</a></h4>
                    </div>
                </div>
            </div>



        </div>
    </div>
</section>


<!-- NEWS -->
<section id="news" data-stellar-background-ratio="2.5">
    <div class="container">
        <div class="row">

            <div class="col-md-12 col-sm-12">
                <!-- SECTION TITLE -->
                <div class="section-title wow fadeInUp" data-wow-delay="0.1s">
                    <h2>Latest News</h2>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <!-- NEWS THUMB -->
                <div class="news-thumb wow fadeInUp" data-wow-delay="0.4s">
                    <a href="/news-details">
                        <img src="images/news-image1.jpg" class="img-responsive" alt="">
                    </a>
                    <div class="news-info">
                        <span>March 08, 2018</span>
                        <h3><a href="/news-details">About Amazing Technology</a></h3>
                        <p>Maecenas risus neque, placerat volutpat tempor ut, vehicula et felis.</p>
                        <div class="author">
                            <img src="images/author-image.jpg" class="img-responsive" alt="">
                            <div class="author-info">
                                <h5>Jeremie Carlson</h5>
                                <p>CEO / Founder</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <!-- NEWS THUMB -->
                <div class="news-thumb wow fadeInUp" data-wow-delay="0.6s">
                    <a href="/news-details">
                        <img src="images/news-image2.jpg" class="img-responsive" alt="">
                    </a>
                    <div class="news-info">
                        <span>February 20, 2018</span>
                        <h3><a href="/news-details">Introducing a new healing process</a></h3>
                        <p>Fusce vel sem finibus, rhoncus massa non, aliquam velit. Nam et est ligula.</p>
                        <div class="author">
                            <img src="images/author-image.jpg" class="img-responsive" alt="">
                            <div class="author-info">
                                <h5>Jason Stewart</h5>
                                <p>General Director</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <!-- NEWS THUMB -->
                <div class="news-thumb wow fadeInUp" data-wow-delay="0.8s">
                    <a href="/news-details">
                        <img src="images/news-image3.jpg" class="img-responsive" alt="">
                    </a>
                    <div class="news-info">
                        <span>January 27, 2018</span>
                        <h3><a href="/news-details">Review Annual Medical Research</a></h3>
                        <p>Vivamus non nulla semper diam cursus maximus. Pellentesque dignissim.</p>
                        <div class="author">
                            <img src="images/author-image.jpg" class="img-responsive" alt="">
                            <div class="author-info">
                                <h5>Andrio Abero</h5>
                                <p>Online Advertising</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- MAKE AN APPOINTMENT -->
<section id="appointment" data-stellar-background-ratio="3">
    <div class="container">
        <div class="row">

            <div class="col-md-6 col-sm-6">
                <img src="images/appointment-image.jpg" class="img-responsive" alt="">
            </div>

            <div class="col-md-6 col-sm-6">
                <!-- APPOINTMENT FORM -->
                <form id="appointment-form" method="POST" action="/appointment">
                    @csrf

                    <div class="section-title wow fadeInUp" data-wow-delay="0.4s">
                        <h2>Book an Appointment</h2>
                    </div>

                    <div class="wow fadeInUp" data-wow-delay="0.8s">

                        <div class="col-md-6 col-sm-6">
                            <label>Name</label>
                            <input type="text" class="form-control" name="patient_name" required>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <label>Email</label>
                            <input type="email" class="form-control" name="patient_email" required>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <label>Select Date</label>
                            <input type="date" class="form-control" name="appointment_date" required>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <label>Select City</label>
                            <select class="form-control" id="city" name="city" required>
                                <option disabled selected>Select City</option>
                                @foreach($cities as $city)
                                <option value="{{ $city->cityname }}">{{ $city->cityname }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label>Select Branch</label>
                            <select class="form-control" id="branch_id" name="branch_id" required>
                                <option disabled selected>Select Branch</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label>Select Doctor</label>
                            <select class="form-control" name="doctor_id" id="doctor_id" required>
                                <option disabled selected>Select Doctor</option>
                            </select>
                        </div>

                        <div class="col-md-12 col-sm-12">
                            <label>Phone Number</label>
                            <input type="tel" class="form-control" name="phone_number" required>

                            <label>Additional Message</label>
                            <textarea class="form-control" rows="5" name="reason_for_visit"></textarea>

                            <button type="submit" class="form-control" id="cf-submit">
                                Submit
                            </button>
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </div>
</section>

<!-- JS -->
<script>
    let userLat = null;
    let userLng = null;

    navigator.geolocation.getCurrentPosition(pos => {
        userLat = pos.coords.latitude;
        userLng = pos.coords.longitude;
    });

    function calcDistance(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a =
            Math.sin(dLat / 2) ** 2 +
            Math.cos(lat1 * Math.PI / 180) *
            Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) ** 2;

        return (R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a))).toFixed(2);
    }

    // City → Branch
    document.getElementById('city').addEventListener('change', function() {
        const city = this.value;
        const branchSelect = document.getElementById('branch_id');
        const doctorSelect = document.getElementById('doctor_id');

        branchSelect.innerHTML = '<option disabled selected>Loading...</option>';
        doctorSelect.innerHTML = '<option disabled selected>Select Doctor</option>';

        fetch('/get-branches-by-city', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    city
                })
            })
            .then(res => res.json())
            .then(branches => {
                branchSelect.innerHTML = '<option disabled selected>Select Branch</option>';

                branches.forEach(branch => {
                    let label = branch.branch_name;

                    if (userLat && userLng) {
                        const km = calcDistance(
                            userLat,
                            userLng,
                            branch.latitude,
                            branch.longitude
                        );
                        label += ` — ${km} km`;
                    }

                    const opt = document.createElement('option');
                    opt.value = branch.id;
                    opt.textContent = label;
                    branchSelect.appendChild(opt);
                });
            });
    });

    // Branch → Doctor
    document.getElementById('branch_id').addEventListener('change', function() {
        const branch_id = this.value;
        const doctorSelect = document.getElementById('doctor_id');

        doctorSelect.innerHTML = '<option disabled selected>Loading...</option>';

        fetch('/get-doctors-by-branch', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    branch_id
                })
            })
            .then(res => res.json())
            .then(doctors => {
                doctorSelect.innerHTML = '<option disabled selected>Select Doctor</option>';

                if (!doctors.length) {
                    doctorSelect.innerHTML = '<option disabled>No doctors available</option>';
                    return;
                }

                doctors.forEach(doc => {
                    const opt = document.createElement('option');
                    opt.value = doc.id;
                    opt.textContent = `${doc.name} (${doc.specialization ?? ''})`;
                    doctorSelect.appendChild(opt);
                });
            });
    });
</script>
<br>
<br>





<!-- GOOGLE MAP     AND CONTACT FORM -->
<section id="contact" class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="mb-3">Get In Touch</h2>
                <p class="text-muted">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="row g-0">
            <!-- Map Section (Left Half) -->
            <div class="col-lg-6">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3647.3030413476204!2d100.5641230193719!3d13.757206847615207!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xf51ce6427b7918fc!2sG+Tower!5e0!3m2!1sen!2sth!4v1510722015945"
                    width="100%"
                    height="600"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>

            <!-- Contact Form (Right Half) -->
            <div class="col-lg-6">
                <div class="contact-form-wrapper p-5 h-100 bg-light">
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input
                                type="tel"
                                class="form-control @error('phone') is-invalid @enderror"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}">
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input
                                type="text"
                                class="form-control @error('subject') is-invalid @enderror"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}">
                            @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea
                                class="form-control @error('message') is-invalid @enderror"
                                id="message"
                                name="message"
                                rows="5"
                                required>{{ old('message') }}</textarea>
                            @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .contact-form-wrapper {
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .contact-form-wrapper .form-control {
        border-radius: 5px;
        padding: 12px;
    }

    .contact-form-wrapper .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    @media (max-width: 991px) {
        .col-lg-6 iframe {
            height: 400px;
        }
    }
</style>


<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

@endsection