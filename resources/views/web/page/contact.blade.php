@extends('web.layouts.master')
@section('content')
<body>
    

    <!-- Contact Content -->
    <div class="container mb-5">
        <div class="row">
            <div class="col-md-6">
                <h2>Get in Touch</h2>
                <p>Have questions or feedback? We'd love to hear from you! Fill out the form and we'll get back to you as soon as possible.</p>
                
                <form>
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <select class="form-select" id="subject">
                            <option selected>Choose...</option>
                            <option>General Inquiry</option>
                            <option>Product Support</option>
                            <option>Sales Question</option>
                            <option>Feedback</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
            
            <div class="col-md-6">
                <h2>Our Location</h2>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Headquarters</h5>
                        <p class="card-text">
                            123 Business Street<br>
                            Suite 100<br>
                            Cityville, ST 12345<br>
                            United States
                        </p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Contact Information</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Phone: (123) 456-7890</li>
                            <li class="list-group-item">Email: info@mywebsite.com</li>
                            <li class="list-group-item">Support: support@mywebsite.com</li>
                        </ul>
                    </div>
                </div>
                
                <h3>Business Hours</h3>
                <table class="table">
                    <tbody>
                        <tr>
                            <td>Monday - Friday</td>
                            <td>9:00 AM - 5:00 PM</td>
                        </tr>
                        <tr>
                            <td>Saturday</td>
                            <td>10:00 AM - 2:00 PM</td>
                        </tr>
                        <tr>
                            <td>Sunday</td>
                            <td>Closed</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

   
</body>
</html>
@endsection