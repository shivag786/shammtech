<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full-Screen Image Gallery</title>
    <!-- Bootstrap 5.2.0-beta1 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Fullscreen Modal Styling */
        .modal-dialog {
            max-width: 100%;
            margin: 0;
            height: 100%;
        }
        .modal-content {
            height: 100%;
            background: rgba(0, 0, 0, 0.9); /* Dark background for the modal */
        }
        .modal-body {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        #modalImage {
            max-height: 80%; /* Ensure image fits within the screen */
            max-width: 100%;
            object-fit: contain;
        }
        .btn {
            position: absolute;
            top: 50%;
            z-index: 10;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 30px;
            border: none;
            padding: 10px;
        }
        #prevBtn {
            left: 0;
        }
        #nextBtn {
            right: 0;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row">
        <!-- Card 1 -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="image1.jpg" class="card-img-top" alt="Image 1" data-bs-toggle="modal" data-bs-target="#imageModal" data-src="image1.jpg">
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="image2.jpg" class="card-img-top" alt="Image 2" data-bs-toggle="modal" data-bs-target="#imageModal" data-src="image2.jpg">
            </div>
        </div>
        <!-- Card 3 -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="image3.jpg" class="card-img-top" alt="Image 3" data-bs-toggle="modal" data-bs-target="#imageModal" data-src="image3.jpg">
            </div>
        </div>
    </div>
</div>

<!-- Fullscreen Modal for Image Popup -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Image Gallery</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <button class="btn" id="prevBtn">&lt; Prev</button>
                <img id="modalImage" src="" alt="Image" class="img-fluid mx-auto d-block">
                <button class="btn" id="nextBtn">Next &gt;</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5.2.0-beta1 JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        var images = [
            'image1.jpg',
            'image2.jpg',
            'image3.jpg'
        ];

        var currentIndex = 0;

        // When any image in the gallery is clicked, open the modal and display the clicked image
        $('img[data-bs-toggle="modal"]').on('click', function() {
            var src = $(this).data('src');
            currentIndex = images.indexOf(src);
            $('#modalImage').attr('src', src);
        });

        // Show previous image
        $('#prevBtn').on('click', function() {
            if (currentIndex > 0) {
                currentIndex--;
                $('#modalImage').attr('src', images[currentIndex]);
            }
        });

        // Show next image
        $('#nextBtn').on('click', function() {
            if (currentIndex < images.length - 1) {
                currentIndex++;
                $('#modalImage').attr('src', images[currentIndex]);
            }
        });
    });
</script>

</body>
</html>
