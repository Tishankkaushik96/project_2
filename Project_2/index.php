<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAITM College</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #f4f6f9; }
        /* Header styles removed, replaced by Bootstrap navbar */
        /* Navbar styles removed, replaced by Bootstrap navbar */
        .container { padding: 30px; }
        .premium-box { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); margin-bottom: 30px; }
        .services { display: flex; gap: 20px; flex-wrap: wrap; }
        .service-card { flex: 1; min-width: 200px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); text-align: center; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap: 15px; }
        .gallery img { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; }
        footer { background: #001f3f; color: white; text-align: center; padding: 15px; }
    </style>
</head>
<body>

    <!-- Navigation Bar (Bootstrap) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">SAITM College</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">login form </a>
                    </li>
                    
                    
                </ul>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registrationModal">
                    Register
                </button>
            </div>
        </div>
    </nav>

    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar Login Form</title>
    <!-- Link to external CSS file (create a file named style.css) -->
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

    <nav class="topnav">
        <!-- Website Logo/Brand Link -->
        <a class="active" href="#home">Home</a>
        <!-- Other Navigation Links -->
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
        
        <!-- Login Form Container -->
        <div class="login-container">
            <!-- 
                The 'action' attribute specifies where to send the form-data when a form is submitted.
                'method="post"' sends data securely in the HTTP body.
            -->
            <form action="/action_page.php" method="post">
                <!-- Email Input Field -->
                <input type="email" placeholder="Email Address" name="email" required>
                
                <!-- Password Input Field -->
                <input type="password" placeholder="Password" name="psw" required>
                
                <!-- Submit Button -->
                <button type="submit">Login</button>
            </form>
        </div>
    </nav>

    <!-- Main content of the page goes here -->
    <div style="padding-left:16px; margin-top: 50px;">
        <h2>Welcome to the SAITM </h2>
        <p>This is the collage website </p>
    </div>

    <!-- Registration Modal -->
    <div class="modal fade" id="registrationModal" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registrationModalLabel">Student Registration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="fullName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="fullName" required>
                        </div>
                        <div class="mb-3">
                            <label for="inputPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="inputPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="inputAddress" class="form-label">Address</label>
                            <textarea class="form-control" id="inputAddress" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="contactNo" class="form-label">Contact No.</label>
                            <input type="tel" class="form-control" id="contactNo" required>
                        </div>
                        <div class="mb-3">
                            <label for="branchSelect" class="form-label">Branch</label>
                            <select class="form-select" id="branchSelect" required>
                                <option selected disabled value="">Choose...</option>
                                <option>Computer Science Engineering</option>
                                <option>Mechanical Engineering</option>
                                <option>Civil Engineering</option>
                                <option>Electronics & Communication</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Registration</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<style>

body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}

/* Header */
header {
    background: linear-gradient(90deg, #001f3f, #004080);
    color: white;
    text-align: center;
    padding: 20px;
}

/* Navbar */
nav {
    background: #003366;
    text-align: center;
    padding: 12px;
}
nav a {
    color: white;
    margin: 0 20px;
    text-decoration: none;
    font-weight: 600;
}
nav a:hover {
    color: #00d4ff;
}

/* Container */
.container {
    padding: 30px;
}

/* Premium Box */
.premium-box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    margin-bottom: 30px;
}

/* Services */
.services {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}
.service-card {
    flex: 1;
    min-width: 200px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    text-align: center;
}

/* Gallery */
.gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
    gap: 15px;
}
.gallery img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
}

/* Footer */
footer {
    background: #001f3f;
    color: white;
    text-align: center;
    padding: 15px;
}
</style>

</head>

<body>
    <div id="demo" class="carousel slide" data-bs-ride="carousel">

  <!-- Indicators/dots -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
  </div>
  
  
  <!-- Left and right controls/icons -->
  <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>
<div class="slideshow-container">

  <div class="mySlides">
    <div class="slide-content">
      <img src="data:image/jpeg;base64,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" alt="Nature image 1">
    </div>
  </div>

  <div class="mySlides">
    <div class="slide-content">
      <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAcMAAABwCAMAAABVceuDAAACB1BMVEX////t4LM3NDUAAADi8vuhoKDn+P8fGxzw47UxLi8lISItKisXERMrJyg5Njfp+v/u7u7j4+MnIyX39/cbFhizsrPNzMxeXF0eGRufajyRkJGMiovx8fHe3t6DfmoJAAC9vb1vbZeDgoNvbW7t/v9ZV1jGxsZEQUJmZGUrn11zcnKCfqHPxa5MSkvbz7CmpabDuazM2uK4uLiJhaKao6nJ19+5xcytuL+Bh4x8e3xuZU2PXDO0rI/Z6PBxSzDo7+i9tKvCxr2ortWQmJ2amIvFupWxvcOSjaOjrbMrj1YtilSBVTOZn8HbzaA+Ni3g5t1eVkOwrZtxa1yjmn0XTTSlnoD1XzifmaZCPDSkjZIYZj8xXkEzTTrWy68cl1e+tZJjSjc0akc0RDhLQSs7MBzLz8SfnIw9MiFjXlNUTD1QST4bDADwzqLRelWWgGiqRS94UEPrVC5cKifJRSaZSjbmZjuHW0qpOSSBQzbDUzchMTVVJCV4YFAyHSW5UDgLHx8RdUVbW41wLihZcVR/m3KNjnJRSnAeFyNnZIByb4mUOiZJNjGeT5gtLViQfY09KjdjO2ZzQ1cAUzNmRGcPMiG6n59ud11Oal5fRF5NhVl/RISpkY5aVWKEcXTSsqMcHT5DQVNgMWmpXEE0Eye5k3WtjnJUfFgAQCckGgcLJyNAXVEvL0ELCx6ZcVu2AAAgAElEQVR4nO2di3sa17Xo0cwwL2YYHsPDIECB4dlOsDAgSIRlWUYR2EgWWI4iVMmotSI7vXnarX1umnLqqrHjNDc36fVNUufU6TlNT9P+kXfvPTMwMyCEEjvp/cr6bATDvNi/vfZea+2191gsE5nIRCYykYlMZCITmcj/rxIKWa1lWZF4wOoJOX7oO5rICcSdCMZfPQivLy6uLSC5vrh4IXxjNZYN/dC3NpFxxJmVfxpeXJNIgSQJAv4jCfieFBbW1l9YTeV+6BucyGhxZ5OX19cQPaEyC15XCDJfJJdXCgQUUpCuX/iZz/tD3+ZEjpRQ5tV9CBAyFEoUFicInBRiKxJWTmEKQ/CVdD3MZt0/9L1OZJiE4pdPS0D1KispfEko2gSpVNYYViSmCBiW2FQBtqwL+/8dnP6h73ciZnH6Ll8XSAH0fiXfbAWXlsoCWYyTuCBkVipi0pYE7PIyUeAqZIEQhOn1VwM/9C1PxCjRV68DfrNxvCQUsGK5JBXtkrAcl5iClFyuvCYVYA+ZLJJCaYmMYKUCQS7sr3pOdg1nzuPx5JzovRs/qlN1+6wjzxI64VX/ecUxA8rD43xK3VKCXRdgK8oViNmK4CrHkqDxzMz554Q5mz1FzmUE1BtiBVJKFldS0soSRLoQlk/gM+bkSITjOL9okyG+qGhnVMHsQHof+MjoH1XGjQ6OB2cZcPjQViFJgXOzlMUS5Bh4ERuPxMaAT1gsmDXWoxDOw50weBvgjxwY9KTUXexYT8ClY5a4H/0GNtrbMU6h/bgZ4/EsZsciimU/0y+PxMgfPJ5kLq+RkNFKRirKjJRZkZbwWSKfLwjQioEvyCoVSrHZPCvFmdIs3FAhhMVXx1YKHxcpQz3MRGy2OCwNkYmpEmcwrPdB5ssjz+MWeSMutzOU4TFMHKa9jpCdsXlBRZt2xGwYxls9SAKxGCeyPO+i/BkdRrfDw4I7kTPgNiJ+G8NzKaf56o4ZFoJL9kT022IWh1dm4On7tc+R4MEWdsZUH50MkwyhbSkOh+WRy3A2m3xc4R0rodV1QYFUiEiFiq04lxIQUugUkoqZSioQ88lUpeAnVpbhzn5CIBfCqfGaAlnMqDtOlykRFg3Ww59zAQTah6MbWUWyLowbPDsoL25obQ5qupEFnCkdEudMhgebGCqpvx6HYTalioRSFPx2UBXF3i6KhLgYfIWbg/r9EhSkajrYKfJK0yWLWsG5y6L4XUMnnp+tkUI+wkFGqVShlNQ8wYXFxQsXws2Dg/CF8IXF6wvIzxeEpZJCWM5LZWDdrPPmujpMYlSm/8EagWXg7ZW5BzDscZke3RtakqB2D4QZAFhQDYbBt1IqwxxrZAjEbXVBipxO8RkdoCyAgLEDZ8TMsJKQocUHFdGwI6xYySNup0yl+hs9+Hc0D4MvTAvksixVKhDdUiovQIBr683V1XB4vqpKK3yweiN8DjiPhKKT5JxdyuPLAOvaa8e7/CHObvgluOFbA8NjxOsHpe4zb3X6YdcUGXIjPYbeQYYW2E+C4/hkry3B9EqWARBcWfMhdjPDQBydn4JNp347/Fl+0y3ZFJULcTbDnsbyOKnIFyQyTxRtvtfwsqC0n8L1C6s3WtUp2iSN3fDmwf6a0uwSVHGWlYuVODBQLw/8TrOkWKN2GU2hkzCMgm4N48wsFIYYNwjxGIYW1L0xPXUxMHSIw+rLAEOLWzuUiRk2g1PbooY9Q6JypTJr1DzHd7FN5X1JkMpLUnGZqFCQDrmwvnl5HvKbGhDI8XC1uQjb0uWYhBVTBXlFEEjpcvCYyzDUKF09AUN3hGEGyhCUAYslGQhxoGM5jqHFCSH27CgDQ6SImPmAQYaKBEHtogwsUoyun1f2oZS6bB9ZHicT+ccCUS4Sr1WEcj6eB+3kwgU+3BjGr4+xenDztATaUGDEppZS0jKWF4QXRkN0iOxTYuihMrGBkoEM/Q4bLHDGHD06lqHFy+n6UiNDqKScWUWOYgitGpfBTIc3ZGxeXUoLckx5nEgAQoHg7KUl4NIvFYFC7a+2pkYQVDE2mjcXYUCHZBhCSi5nlgShORKiw8+OcoFOwFD2exPsoFXjYDmLAxrzjN1U5McztFjZfmtqZBjyD1olRzKE1haj9xISrLl5TfiV7x2i62mN/sjrwmyJXMov2SOz0OZcXA1PHQNQo3ijCTxKMlUsFsqlgl0ghZF9okNkUiO+Hp8hqOsWC28qK4vC0II00QxxDIbIgKSUSmZk6BaxwRs/kiE0jvU9NWwwwBZd35/xK3oKymOgm/12Ur4ggZaULTDCbArGzsI3G+MQVCjususCARyNJZItFAjQnF4epWkMRo2oeOMzLFOggAPQozd2fIgh7BUHII7DENm6So9o0kPK1BZCOZKhw29wCN0UBV1EnWHrdkWmtXOwx9qB40ggLBH2ilSkGNAWEsJ1vnVcK2qgONU8WCCIYnI2viKQmZK08NoIP7Fsw6jykXG5sRm6ORGcxMkN2HsKQ4tXNBiZUMZhCFtBTHF+jAzBjdkHdj6SIbJh+vvnKNkSZ/RNRs6vKTWwrqnMd89t8V4WJF+eLAqELyVAV31sJdQobqxeJ4WiXCYIaQmfE9YG3eGehGCx+8tHqOrYDD2KZwzdaaOpoTK0zEQgBH3zNxZDGMPhkIoYGcrMEJfzaIYwjNB3CH1UVnERe02Gzz+jvoPlwXBHlce44l5dE4D2AN+AAK6CED44iRKqEBurp0FPKBBSmanYZoX1EW08jGhiNlYsD4sqjc0w6Ue/GpqLRgtQY2iZQT67zo4Yi2HfPzcwtLLckHDw0Qwt+nibg6OmgSsE7kY73zTH9ipeVCkPrvxd7NP4IknOcaklKV8iCakZPjFBCHGKB50iUfH5CKCQBSF8dADcnbQhL9zmt1sH/NlxGYZERnnDma2aHkMFoqsPcSyG8ISDDANiZFinZTfGS0O6ClOGLqL6PovajJiuefVQ/V3dSV4pD2pIeYwp2bBAzEpFdm4ZI4iFF1rfBiGEeBNALMaAKuYjc9LCz45u4t0+kVEGa1ycuWTGZVhWPWSL1WzV9BlacqIB4ngMWR1DphwKhWZyQZvLPjQUDced5HJGlbKsa3308TYZWXHQqtH8edkQ0I1xannwA+Uxnky/ukDKeFmq+JOgN2saEB7bqOpiODQNIQJdzDCVSklaHDWI4o2LSt3DKJO9Pi7DCKamu8qwBuuHqHQMLQEUqtZsnvEY9gLpqFBxIJxtiGuIBDJkXKwmfv2PYXoOodPP9bYod+oUDTFSUB5+tTzYb+VoxBelTJ4E5V4pkGTzUE/t57/4Hz8fRZGmWwd684c/TRIVeww0yL6iNKI1hb8iwFCo8vHGmx6TocflokQkfjhMoY9r6RlaotDF8GsqOxZDwEUZZUJeec7jdULHn48esa++Lc3p6y10e1hkHAUohRyM7yrDGVa/uRd1BjDKNqQ8xhLvC9IyR+RtfGSZFPYPDFr4+hu3b42ASDfefOvt3f739BSwTok5oIzLDEMsrB535QwLKx9laD7GZChTM9rbhMmqMTBUIIrKJcbuD0WTXQoHpoeOZo2waZR4G7qwXTG/UKhHbabNYxjorsosrI/sMQNuQ4RZI4glMSlIBEme3qR7OCCid67euv3mCD188+qtq7+gtf3hEa8tEEAVY2whX5L2jx0Jc1tZxjQsNx5DYI/rfgFmaOqMDBWISjczFkM4QKGoU58h9EIHA96W0QxhyAdZWyGR7++OgjIoxDRE3FkGWkInzRL0HAqCIBUw4NkRazYtvEaH4cvNt29ffe+D6lGKSFd/eef2rbeb4Hta1UZ694ZAVCIlNLC48Orxnuu0z2YMf4zH0DBeY7JqTAwtGVi5kWMwFkPgrKgegM4uha2pa0iVHMlQi7dF+x2y6ntGqaN0zR3jMfakiV6rC0QsGasQqQIh3ei1i3Rzg6bn33jTfvfWTfPQoU4O3n74b9j/rIJuUetG6eY+ScyC1nQ2lZLWR2fDKJJkDHGWsRi6OX3k0UEZrBozQ0scDTMmxmQIfAK1Quh9i+Tw1nQkQ3hfsDrYehXMCXScB03CkHGx/t0ytnGKTSeesFQqFZZwmPG033MM6Wq3u0tvvHH17t136fCRsjv/q1u33vtNlW51f91TTnYNpkiVI3lg5A7xLxwzpg0hv+Gex2LooQwdP3S8+i7zAEOLDCH6Q2MxdLM9d1PPEHZlJ4q1QfEhh9Dr7x8XRykZXrFv+7jNsWNgsp6QIbNQ4SRBWgHO/RqrYaCnHtXT3Vbj4a337jTo5HNHyL9foA9/c+fOr3fDV2rbWotLVy8DLfRlCEGokOuDzY93INUgyZ+YodwLVCExhpMHGaoQndkxGILmTrVAzHEa3ehwT0YzRPG2kL7dh79OdJZ1TakTN7v1xyXzmcUblgpysijll0ih2evT5ul76XS63fC77A2aln8E5d9/9KPnfmSU5y6ARtTucs1fSad3wrTqZNDN06QgV6RKCS8svDp4xYF79p2YYYhjjBvs+ljNEIZoRAmzZVzHMpz29zMuzPFSUPxmpRnNEIYLmKjL37+SG0aVoryuJxhk6Dshw9R1UpDmqJSNIK/fVBkcfPB2eOrr9NZvw7ArnKLlM2eee3Dm/pnnnjsDRXlF7y6Ab+kq0+q2dzpT87/5hWqbri6QK3IpUq4IwuGM+Ype3Ny+yoY+fByG5gwUo1UzjKEbZWf0et6jGYJmOaLdoJEhytNgTQcdwxDG2xhDJBBmdDD6AUMnbr6P+MmGohw/lfKpoiTlV0jhsqJH9O4bVx++fdDobIff32geAntFfumll+6/dAb8By8vPfgd+KvIj/YBwVaz9X57u92o8j03I7xOCitLgKBcWRsI1nhxU112coaspjEYuinOVA+mYfqnlvA4jKFCADuWoZXCxBntA2Zy4MXB8eZjGMJ4GzJieoLG8/XerBM3WaHT3AiDZ4hkgRE5F7fnKyRx/bKqhhvvvPnerbfutGzMza87O63wbvyl+/dffvmll18+c/+llx/c/wh+QnJmn95t1tqPMBu2e+2DWw/feUftFIGtC+eaSsBH/KlZ67xi3LihzBoSwIwMQ9YhvrCHips3ZXRWzVCGilFiYDikpLIiRvWRmBhaykDbeWNo0D4wemnJ6e+YNw3eK1v0USUnZ6oWQXZUmsOgyGtCpbASx1OCcKCUP70RrmJ37169G379w9V0bWdnqxpHwH7/EXx98OCVjz766HcPNIZXtkBX+L8+3mjeunrrvb/973+oingOEASVg0oK62ZHyEsZm4oZ0ejSGhhaIzw3GONKGi0a5az92j2cIYKolTdMJh+iP1E/xumgmRkiB4M1HDaEoV2vVwHenNAYtRnTapx+o9+ZEM2NzGhx3JBKeHypOAuMUjVCQ89/Uq1+cPXqw1b4Y992pwNsFfnlj4Dm/f532Y+AEv6fj155BXC8/3IWqOY+3drZ3t7b/Gqj+cbt2w8//eIPVSW+c1Mgl3F5TigvDzSmoLSp/nRFd9BvmkmChmC1b+EobsTc5oVM8WIk9r7p76SGt8Uhqlfe8CJmV9ph5XlbvyEFQplBu6EuszFFi0IJ9bLGhO7piP60wCE0pWyBqmSIaTjB52i/PAKieWbNMeLZF2aXsNQyQZAXWlpTWv+69e5b77l2V7/YAcZpepuWsy9ns9nf389mPfcBQkjxlVceP85mAcNHcJfPPw637ty++unHW1uqMt+4Ts4WJDQJ/IYpcAQ1xiamsp5QKJHNuPxmnYKtoqi2NSjENZB96RsWMIFUVAV3+oc1k/DSosYwgKLLbNI6E1IkG5A5F8/FDCrA6TpZRUJwjMjGB73OXAqHV0P5HqlsSJNENmmsGjIjmuzOJBbRf4QZzTZOKw/eXKWPldR1mMy9nFoipVXNN2x0u7XdjfBnH3/2f9Pteg24+rInW455fv84+yAbfPzKK1/+8Y/gBSD0BIAebtU76fRnm5/Z73z6cbf2icpwPoyWXpjNp6QLJhPGG4ETxliRi+CRSASLGhFnUiL8Vi4rRyVBw2NUqumy7GfjA51kIs6C4zhfwOIty6yLzww1OnM4sto9GU6ZtuYCdwEFxzmOE+WA/iBnRoanFDMGTXTGRRuDucDNy16LI5Nk0Y9RzgKFE13G4f4sZejtLbpgkXpGXXlwEeboRKMj5GcSKQhSpUAQ17XxCnqjW69//qix8cUX3Suu8E2gWfK5oPXcuT89Pncuei4bjH35H3/845fgw7lzkGH3Znizs/Xhpx9+8VUnXetokZ5ViZgtM5HyHHndWJMtTqsmnpnEQHA3oH2puNluH5406pQb7THA0KselrV40Q6B4Q68B5VvwmqUrGdmJuc03Ysj0Dul8UrRmCtetob0uxjFcMPTuDlPxmmcyzWtK4+Zk0+JDzWl5Uwc5+MCeWG+F9jupJlO+pNHXz7uVnd/06oCPTwNeJ3+02P4B7wJfvkfj2OnVYa7GxuvT73e/fjjbaCze+ktLUxwcJ0sLM1KkkQsbJ74viYyvmT3JSZZKc1JhLDZC3fOv96tMbV0d37rkL5z9603gY9/GsqfnpxWJfAkqLyxAv/wz2/dbdKdvS9At4h1ur2A28YFkpCWk0x8VvrpZNWMZyjBRZIoJ+MVgli72Yt2Xml10+29bnpvq9p85+obt4Bd+mMovuiPNTmt/r2wT2/88tbtd6obnW/AMbX0Jw2+ofaqBwJRZIqFFUwKTxaweYaSXCAIqSiWSHKxn8pW//r1Tq37q/RWZ/6DzVtX7zRo+Sc/HpDTkOP+Pj3/y6tvPHxz90qtvV1Lt3fDn2hB09UFoTQnEJJMDHiIE3mKwi/A+WlEDHgWG2rR0/Qn6fpBt810Ol8fXr398DdVmo4//xODnP5JeH0/+pP159dBW/qXt9++/dbhdr3TqW2/+81Opxf4vi7kS5JU4MjF4+ayTeTby/QLygxQkhBeUGOlrT8Arx44C92dTexelX3vdpOeAgyNEn4+/ON18PI8aEvpqYdX77696/9Vu76drnd2DqqKVUMfrpOE3Z6MrJBrwzPCJvI0JNRjKG02NFuknU4j1z7dvdn4avNa9RDo4ZQKT/nbnGpWf7LRaj3fnG/RdHP34cNm4/06PGinBg4Lqx4iMGqEYpGQyIUJw2cnuQtoBYziCrmwqpk0jyCLOoLY/vLTz558tQ8ZKlK9WYV/ng9PhVu78+H5RhMwbB/Y+I93XWlN2qqXXwUVZG6lXC7npdWJYfrMJLdeSUoEWSgAH04LlgJNutI++OsWxNj+rP3hh5/u0nEajgrTU9dOXZunD95t0GE0Oz88v9uiq3vpept5H5Cv17e7Xai/ao94WSCX8ssyVZRemKxX+8zEs16JVIAQ5OKBFixNp/+224BTtAGVHbn7xYdfAT2kG9cuvjvfPHXq1Iv8xVNnm/MQYfXdiw9b9PxOulv7FSBfP5ivVjfuAfZqdtQNOP8m5atIwoThs5PAegUG+vC8oLkWdPUPdWCIhl+n6dYW0KnOp1+B5jK+ew3gO3sNvL4I/l88e/Fa+LB5EXwCneWjnW1gA6WvzCuJbo/S/9ZUziUuwAU2inNLEz18hhI9V7FLQEii5x7SGwDLu++s3vzzX8K1NMDT2J2i7S9CDTwLAJ4FCM9unoIfgZx6sUU36NY2n651X9+dn3/zzzBi3uo5iGQ+Hk8tTRg+SykvEkUSTjgkdC4+0Lt3bj+8e/fqLw63au3aN9u7dBJq4VlIDmoh6BUvnrp29uLFs6cutujmJlb/z/SV8M133rj75lv/RTdcWsxuc4EQJEGSBOGFI1ILQsemHBy/xxHi8I6zXtVwccMl3SwJY3RJmVOWM9yPezB4YZx6FjIN2biP/z1u78nC3uVzZKUwmyoR+jAN8Adv3bl19e7th9XmThvlqwGGFy9ChBevvfji2WsvnrpmP4UEMOzU0ztMrdm6dfW9q3fe+QXdW4YB6CFRjBSWMxXhhSHlmchE4IQiPOUBBZbCOQ68Z1JBncZ6yywe4ThbFP3uBNglomZTxeDuKTfagidTQfPpPXEc58RIXCliXDk5FG3oOAk3yXCn/qEhHJwN/M1hcM+426kcgq6B45EUXNYQ93GGjRl4g+rSXFZ4zkhM+UK9IofuVM3FTMTg4BJnj8JresGXupVXnLiym8eGLn4ChsF1gZmLL/nmhEX9rFG68fqdNwDDw+rnnXQt3Z5KnlIFqCBsTKEeKkxboNes1bbuTW3euXv7vTvX9Fn91ILgW668tpQa0paGkricA1sduTgqWCvvynkTZT/fmy3t9uEx60wgxfI2dQU13WoaWR6tjsIxcW8igLGcQR9mODbo8QTslM3Fo2GfoI33eKEEe3McArxrBiXV6NPU0NzBDJ4NWbxBPGuJB8AhOZ7xwUP5GUuKoZwWFp7JyjMZuBEPWTKMXyPhpJiyxcnBLzKMC+6XpSwhSpurJuMZ8HvilM0mIuheisF0KodmK4OLOy3ejDlJapRkoW/BVorApmnqGdL0z/8LEHnUPdiudXbqhxrDsy/CxvQaalZfVBiGgd2z1b75603bnQ8Oqob1pDYFgRGWSuASAwxzXH9ObQKOr1l5lIKZoDA1bzQUSSkHOYIc5kIVk+sPqXtcaGyfU6jKTETXRFm1EvDKLmX1RCuvDev3TpBgUTpE0pDcFg9C/VAqUQ63TMMSdlBK7osTrpHAqctwJVgly8YJ64eogXCj9Gx0uqANXdHtAAyVtTFCeEbZz5nhMCXnCcP0EPkMvKhy8RljcsdIye2TTJ4nmTlybVPXll5pb4UbP/8LcBbr7XR9L70dflFlCBGePaX8Rww3ttPb9Tq/uUs3DjemWuFHG73zNIB/WIpHCvb8AMMEp5+tBjsNwBAVMygn9LPckX6WbMjOoMzeIxmGKF1WkkeXrWkVMUi3z7B/BwrDFG/TaSJkGDPFlJxUL38p1UsoAAy1EPAAQ3WrdkWVoT7/0OtXJqdleIbBeiUDGaZGrENxlOT2haJvdnaJ7Pn4MLv0Xg1Gzb7e+rx1eLnz+U67ZnvepTWmLyKzpic36XZtO93mD8K74ebh1s5Out1bEgUwJMi5AjlHSqtGhg7/wJo6GsOcS2EY03cJbmXy0JEM3WKfoXHU3ErBPY5mGItF2b4mQoayKX/8KTGU9fkYIQ7lJsZSGRdj0+4MMoy4LCcW7wto5jWcZMZoCDdgqKVe79Rr4DWd3k7Xtj+h57GzPVHcCihn5anG1na3A5rbenenvgP3B/Cr/XgpeqYJsWCaaRIcLFONoYdFWXAhY/6CV3RZRzLkeyMjZaMexRhqepQepixltrfcCNJD1pgm/3QYJoyp3DMUTHWLpSwZtjeVStHDk69cqo1bEGjcQs0u3au197Y77W69vb23t9Vtp7vbh7tT85qErz3cUN/u0vP3tndge9vutLfb7e1OB7iUbTXm3don1ZObGfY6vb6o/aFFVnqEgGlaTQo2pkcy9Lh62YtuUzKqgwOFCRiaLdc+QwhRLXDIcIazMVGdV/F0GKYMiWxwklAUMbREKW0+MGSYEHkseMIBc/eqpBYzGd6oKpmhN2tAEevdr1sw+L3zeXuvXdvq1jb6Mw6Trd7bjW69m8bqYJ96vX7vXheNd2wpLWmjeV09N7ForNohP2PO9ALFzHodjpBPnZJiztVPcEcydDiseH/lsIR5/RGfPwFOzltzQLL9FlzHEJajogyQoSUqMjaW6vk4T4Wh22bKh836ywpDS8CvrpULGVoyFGOjXMEThUTgOL7CcP3995NwNm91q3aQrrUa1c7ntRoDNCtd2+ts1be2GsDzazRgmBTObIMEDz8HHWCnXd/eBj5iuh1uNVptOIIIw6X0wftwhrhy7kVjC+GlBleus/IYcKwoNW902mVKyQwdzTCOp6z935zzm6pHEKgoODnPUhQl9r/TM7QE/coUC8TQkkv6bRivTfZ/KgwdoqlOhiJBlSG0u5DxjBhassAjYvgTTbfI9HRlTcTeh5h2tw53u4eNK0AZ92ActH5YPQRg0ju7U389vPf5AaS4Eb7S+vqQfgTb0CvhVqe21dneqqe7j1pT7e78o28Aw4aLuaG10+QFY3KemxvGkE04QwzGort3iqbFMUORUf2hTrKsya7MRhz9tnSmt9nA0GLl0EzvuAomBHxLTH3kwlNiaOqQQ/iMxlCDyKs/zgv8XWZgZeQRYl3X+izpBvMYjTc06fn5qSvA69sDVk2tM3/Y2am5uun6dhuNC+8Chs2t9E669vV2exvoX/e3rXuwF9zu1tLdFg0g74KqsPHEdUE7tXDZdEeybvX/XDQYjGbV/jDBqSvkMSY40Jsei+EMa0oKT8kjfQv1eA+CGO/njCR4m3Kxp8TQNLF3BgacVIYqRL6fhZuz8yfIXvGGSXXZfKH55BIaB4btJHDct/aADn49T4dr6TZW2+luQ2N1q1bbTh18003XugBwGrvSgRTb1cY9oLad/+yku6idhan6Z/6O1ohGJo15GmnO358U4s2wbCqh2aVRXpk9mWKMK38ga5PreyRHMnRyxrllbuiXHc/QkotgXC4VtCS0iE+IU7ybp2PTJBm/oR7H0cJf2sUhRC+WscxoPmRIPMnEp5+hhddD2YPXsDPn31e9gnB3u1bbqR2Cj0DF2nvpndbr9fT2HrA+23sf2nY62+0O6gLnHwEbFvBu0VNo/KnewXaVKTORS/wmWncfcLw+cEMpV3/TjAv+SM23kBm0LuuMH8N0PWIIWat839I5kiEoaMNSQBloEo/B0JLjMB7U/lxPX+JKXTiOYdTWX8f5aIZZFtPH1WaQq9FjCCHyoJHJ9uwGzpQaP1LkNcEbuIk/eXDp/Pnz97WgaWPqE2DXQLMFtJlMbedwHqhebaferddrgORWd2trC9qgVxr30vW9Gky/oKvAy9imwyhbnG49OX/+zH1X5KeAo7Q+MKnVzYi9gs4ZGBoI4ssAAApSSURBVDopxUzz2Rh7r+Y6lahy2dabi5lhjmLoxDHdI3qiqLDGYQg1EYDJaRFVhzqF7TiGM1SvdbDyI3x8hrH3IHrRZBsdQwgRMPRoffk0fpJsTmv4cuTJmUvnL0GIl6h+sKbdhUZqPV3/VR0mV/x2p90Ngw2733SA2u3CtUza99ItlLoBNPEK1L1P9jbUeCloSs9DufQgKfo3/3tIB53CU+qP7Omhspc3grkgHtmGRZRxnGkrrkBxcuqSXQlgcqAyGsIQ9KkYLyuqEYorhslYDKFnGAQvCjp3Sn3MlEPPUOwd3Z/RlmR4NFfKGRP7ExH7DJ0KQ4fNxojqys9BBaGeIYAIGaqT3tzxAf95lDgDjvIDUNqYD39y5vzf+6vTTB0C62Ujnd4G9so8ePcJWkMIUK21648gKfDvr8BIbSGfsFulW3u91b/phgj43Rfhic/IlqGGco7B7VE4TyRl48tOZ9TFWhWInoiNS1kzbJnjWT5uDciR3lyuGZeLtckygweyLNzdKzJJ70C6VYhheTFZtpbtuA9V/VCZpzzGegQ2wROE7LLu5nI40EOKhbcVE1XLcDpHMeo+obiNyqETOqwsr1VBi9tOuThZTuJxp8jH1F1j4PQO9XibD4W/Y5wN+FTg9+AYqmHukKxfiDEbAQwpCl48xfEnnTmTYEArGre4cz7877rRC8Cpgbz9e4cofIO4tbpXms1fp++hBrMahi7jvXu1nfTO3/QLLIKm9Iz9tag3AnT78ZGtgteaiUPx+eKBAHiV1d4gBDbLQAWdwbg/gsuZmf4h7izY2WedtuTiPjnoTvp8vuQQJc/F5AjuimvPSYvrTq5KRtlk98WTuuICnWEC3k48HtCsCy+6Bnorw2OQy+ORwU66Hj0DDgl4LW7Zp3ai6PRI2RJwV+V4bzTORfC4tlqwA5xZH7/KpuCvghe3fotF9iOXLr2GKo3T6prSC03Xu/NaDA669eGdLaCT89s79xQ/Xxmn2m3V2obVwOibXBwtrAV6xYE5vCcRt/vbJjV+uwO/y72OIyN/z3d6UFf5Qf+ZZ88bVmajG3s97aIbG/eURHzAstvZaPUH7Kf+oFs5EXy9FlULY/PMmUl68PciCa4fR3QfGiH29It+9El75xGtZb/Vu9qsbWjGGhBu9O1ir/h48oTZ70d0a/648aZh4eAewsOtjz/e0oFqf+jrDuyFdnxf1wOaHxI6kWclunJ2P7l/ecjDZejG1hdMt79GNN3obn/WPhzYETSzT87orZgTJBVM5CmJ+8n5M6uDy5XSj/a+2To0tJhbW9iW+RkYdOPGg/P39VGySWLp9yy4GIs9Bp7d38PmhdjpK19vTJnMnYNO95FxE73BIG8iUJZPEiuayFMUZ/LBJQAhVf67vTpA0aybNN2ozhvM0cbB/Utnzp9/cObMk8xkotMPJmWghj6CyPP/aI7xrCA9V7rRfJ95vFK8f/78+b8/lQdQmcTtcKrJiu7eHwcS5VuL7o/FEVL37e2gP1LbydzQu/t7K28d4Ihph+no/lsgIbfWXWhfhxz945Uw0bf+yd9SPK77FYIQKiUOH+u5eT2E1X+w7BJcrujMpaf3QMa+uMt4hFNWqoHDp9CAzlm8OJrxgyUslqyyBqgVh8UW5cC+NribsoOaHZDFUZDTgSsJSm7cvOZkFuVmo9XWrGpieMJSVnPN1EVlHMDSdvYytrwY+CArZ4OHeURwZRibsyoLF8Xh24HEk2ctoRJ6hKxUKa0PtKejGE7xSzBFjpDK8ZMvk3O8ULBg3FHoqigF6I7MqENSzmjEYfEoDLPwaXRxG9xshV+iCLbDo2BPZtBODlF59ICHpUyK6ImEnE6nFY6SZO0OJxS3JaqtAacxdOoYsgAohZYEdsNEgDIckHdngK+GbsTtRMFr+3d8FteJxVGE6YQreUIgC9b5458yo7SpjfkVQiIKcMR39lksZBJUV7WEYU8zQ1CkOT3DrOrupqIWS0TRQBGOCXlxN4OGECIBNCwgx0QzQ6TFgD5g0IsvjWJojcO8kRT8BjLUMiptHnAj6H7QeH1ucBHwZyuOJZgTWkmtzM5KZGVu35h+PxTg1O7+HGhF8/llOHBPPouFTBhduEfPUMlJBX90DPU2scLQiYbjUhmLFeZRg9YQDlGGIonIcIYO0CyOx5DxoO0Zl8LQ2veGs0oyYhQ+08+NP4tqPVJyQKVilWJ5rgSntc2u7FeHP5Z7SnnU0+7+SkUgiUomtVQokmTxWz83bIRMoxE3bwKIgaGYymRiDHz6SI+h24IGikPKvn45E8skcUjVAUoSdqLgjSMDVDQYSJjXpFYZWnjAkPWLoggXh+0x9PvRTCZ/n6ET1iEnaKhtMcQw1U8DybKxWCblUjJKkt//+jzu7Bwh5YuSD7SpFUISZuesG4hjH6X6YXfDOlcRpEp+Tp4tFWIrRNHzTEL/CsM4jousgSEXyHmSMiShMQQUGLhvFJQ2DvrDWC4XU3LkArZQyAmHkYAmwZX9ceeMwtBhzWaVmL/G0A8Y2lGN8er1cAaamiGdHqIHBECGIaC5gGFUx1D05LLa497i37tVY4E/a5lcKS2RhCwIpeUKKZCV4tK5/d2NhiYbu/vnlooVQZBm51ZKKyuz8pwkFKzPavAmqSY5BG2aXQo7QaU/TMLeLaEkhmdB2+VTp2rM4GpbGkRNri0JROa8qDVkE96kRWUYsieTStBfZQgRjdWW9hiCLjTEeoBNpLRB1hmlP3SoD2HzPaUnNp9QHJ45QG6lJFXscyvSSoGUBIEkZ2dnC8W55QL4K8DPlZXZGOSX91WAzj4bHUSSVbuUKNBDO+rv4AwG1S6FU6RUcyIjq3PhLJCI1h/KdkgUlW8yhigEMxmPxrAvqjJnOMu4DB0qQ0s8yedAUx1QdgmoNk1CybqQf7DBm9xKQSosrQBtWy6VSHluqVIUKvABMmRFqFTyywCyPb+ULxUKJQk0p55nGpqJ4sFEKOeDmTU5PJrwZsWMlu5mQa6DL+LxJqKocAN4ORGaieGgBcNVmyajWTo53AkphOCM30GGEU8u55Gh2lqZGZjdn/NaouidZ6h/CP8qDN1+OF8gh5e9Dg9ccl71V5WcrMGHeX9/EvIAc6WyshybS1bkfGmFr5RIoZSRUqDxlKVMgZyryIXSMkGsZJ+55eWNcRFXUJnV7eMidmS42JXLZpKgwKxYhPOpuVBlMeJHjxpWrQlPMptU7zBpnYYJcz7g7ieSJoY5+DzMWAD1r8rDMcHxAfTGbnEqF3OAo9W3wB+Ec0aTCKg3OQOvHItEUH/sSSpVGqZsDD5X5/uVhGdlVpCkwvJyoZQvJktCIelbjhX55VghVSELkPGyJ/evGh11jkUn88MvGwm0cW6WEASiQswWhHylspQnCpVihQQORXHF8y+9Nml0jJ7OGTl+n+9DQp7cyspcoQBMF5IUhEqhsLyy7PGE/lUVsCep4wOL0X+mVAa326tJYvpfnt5EJjKRiUxkIhOZyEQmMpGJTGQiE5nIRCYykYlM5J9B/h91r8rhRMwsfQAAAABJRU5ErkJggg==" alt="Lights image 1">
    </div>
  </div>

</div>

<header>
    <h1>SAITM College</h1>
</header>

<div class="hero" style="font-family: 'Times New Roman', serif; font-size: 20px; color: green;">
    Welcome to SAITM
</div>

<div class="container">

    <!-- Premium Paragraph Box -->
    <div class="premium-box">
        <h2>About SAITM</h2>
        <p>
            SAITM College is a premier institution offering world-class education, modern infrastructure,
            and industry-oriented programs. Our mission is to empower students with knowledge,
            innovation, and leadership skills to excel in the global environment. With advanced labs,
            experienced faculty, and excellent placement support, SAITM stands as a symbol of excellence.
        </p>
    </div>

    <!-- Services Section -->
    <h2 id="services">Our Services</h2>
    <div class="services">
        <div class="service-card">
            <h3>📚 Quality Education</h3>
            <p>Industry-relevant curriculum and expert faculty.</p>
        </div>
        <div class="service-card">
            <h3>💼 Placement Support</h3>
            <p>Top companies recruitment and training programs.</p>
        </div>
        <div class="service-card">
            <h3>🏫 Modern Campus</h3>
            <p>Smart classrooms, labs, and library facilities.</p>
        </div>
        <div class="service-card">
            <h3>🌐 Skill Development</h3>
            <p>Workshops, seminars, and certifications.</p>
        </div>
    </div>

    <!-- Gallery Section -->
    <h2 id="gallery">Campus  and hostel </h2>
    <div class="gallery">
        <img src="https://saitm.ac.in/media/files/Seminar_hall.JPG">
        <img src="https://saitm.ac.in/media/files/cateferia-1.jpg">
        <img src="https://saitm.ac.in/media/files/hostel-1-650.jpg">
        <img src="https://image-static.collegedunia.com/public/college_data/images/appImage/56243_buil.png">
    </div>

<div class="contact-card">
    <h2>St. Andrews Institute (SAITM)</h2>
    <p>Get in touch with our admissions or support team.</p>
    <hr>

    <div class="info-group">
        <span class="label">📍 Campus Address</span>
        <div class="detail">office St. Andrews , 9th Avenue , <br> IP extension , patparganj Delhi-110092 
        </div>
    </div>

    <div class="info-group">
        <span class="label">📞 Contact Number</span>
        <div class="detail"><a href="tel:+918505930071">+91 85059 30071</a></div>
    </div>

    <div class="info-group">
    <span class="label">📧 Email Address</span>
    <a href="mailto:your.email@example.com">your.email@example.com</a>
</div>

<body>
    

    <!-- Google Map -->
<div class="premium-box">
    <h2>📍 Our Location</h2>
    
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4247.984183045676!2d76.7673312!3d28.449032199999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d6bb18c31279b%3A0x11d335a5bc228dd6!2sSt.%20Andrews%20Institute%20of%20Technology%20and%20Management!5e1!3m2!1sen!2sin!4v1773876871086!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        width="100%" 
        height="300" 
        style="border:0; border-radius:10px;" 
        allowfullscreen="" 
        loading="lazy">
    </iframe>
</div>

</body>


</html>