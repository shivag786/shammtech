@extends('super_admin_layout.main')

@section('template_title')
    Team Management
@endsection

@section('content')
@push('css_scr_link')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<style>
    body { background-color: #f4f6f9; }
    .card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .card-header { background: #0d6efd; color: #fff; border-radius: 12px 12px 0 0; }
    .avatar-circle {
        width: 42px; height: 42px; border-radius: 50%;
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        color: #fff; font-weight: 700; font-size: 14px;
        display: inline-flex; align-items: center; justify-content: center;
    }
    .avatar-img {
        width: 42px; height: 42px; border-radius: 50%; object-fit: cover;
    }
    .badge-active   { background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
    .badge-inactive { background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
    .modal-body { max-height: 75vh; overflow-y: auto; }
    .photo-preview { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; display: none; margin-top: 8px; }

    /* Crop Modal */
    #cropModal .modal-dialog { max-width: 520px; }
    #cropContainer {
        max-height: 380px;
        overflow: hidden;
        background: #1a1a1a;
        border-radius: 8px;
    }
    #cropContainer img { display: block; max-width: 100%; }

    .crop-preview-wrap {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 12px 0 4px;
    }
    .crop-preview-circle {
        width: 80px; height: 80px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #dee2e6;
        flex-shrink: 0;
    }
    .crop-hint {
        font-size: 13px;
        color: #6c757d;
        line-height: 1.5;
    }
    .crop-hint strong { color: #343a40; display: block; margin-bottom: 4px; }

    .cropper-view-box,
    .cropper-face { border-radius: 50%; }
</style>
@endpush

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold"><i class="fa fa-users me-2"></i>Team Management</h3>
        <button class="btn btn-primary" id="addTeamBtn">
            <i class="fa fa-plus"></i> Add Member
        </button>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle text-center" id="teamTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Email</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="8" class="text-center text-muted py-4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ── Add / Edit Modal ───────────────────────────────────────────────────── --}}
<div class="modal fade" id="teamModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Team Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="teamForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="teamId">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" id="t_name" class="form-control" placeholder="e.g. Shiva Gupta" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Initials <span class="text-danger">*</span></label>
                            <input type="text" id="t_initials" class="form-control" maxlength="5" placeholder="e.g. SG" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Show Order</label>
                            <input type="number" id="t_show_order" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Designation <span class="text-danger">*</span></label>
                            <input type="text" id="t_designation" class="form-control" placeholder="e.g. Founder & Tech Lead" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Designation Color</label>
                            <input type="color" id="t_designation_color" class="form-control form-control-color w-100" value="#0d6efd" title="Pick color">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select id="t_status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" id="t_email" class="form-control" placeholder="member@company.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">LinkedIn URL</label>
                            <input type="text" id="t_linkedin" class="form-control" placeholder="https://linkedin.com/in/...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Twitter / X URL</label>
                            <input type="text" id="t_twitter" class="form-control" placeholder="https://twitter.com/...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Instagram URL</label>
                            <input type="text" id="t_instagram" class="form-control" placeholder="https://instagram.com/...">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold">Bio</label>
                            <textarea id="t_bio" class="form-control" rows="3" placeholder="Short bio about this team member..."></textarea>
                        </div>

                        {{-- Photo upload + crop --}}
                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold">
                                Photo <small class="text-muted">(jpg/png/webp, max 10MB)</small>
                            </label>
                            <input type="file" id="t_photo" class="form-control" accept="image/jpeg,image/png,image/webp">

                            {{-- Cropped preview --}}
                            <div id="croppedPreviewWrap" class="mt-2 d-none d-flex align-items-center gap-3">
                                <img id="croppedPreview" src="" alt="Cropped preview"
                                     style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid #dee2e6;">
                                <div>
                                    <div class="text-success fw-semibold" style="font-size:13px;">
                                        <i class="fa fa-check-circle me-1"></i>Photo cropped
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-1" id="reCropBtn">
                                        <i class="fa fa-crop me-1"></i>Re-crop
                                    </button>
                                </div>
                            </div>

                            {{-- Existing photo (edit mode) --}}
                            <div id="currentPhoto" class="mt-2 d-none d-flex align-items-center gap-3">
                                <img id="currentPhotoImg" src="" alt="Current photo"
                                     style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid #dee2e6;">
                                <small class="text-muted">Current photo — upload a new one to replace it.</small>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="saveTeamBtn">
                        <i class="fa fa-save me-1"></i> Save Member
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ── Crop Modal ─────────────────────────────────────────────────────────── --}}
<div class="modal fade" id="cropModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fa fa-crop me-2"></i>Crop Photo</h5>
            </div>
            <div class="modal-body p-3">
                <div id="cropContainer">
                    <img id="cropImage" src="" alt="Crop source">
                </div>

                <div class="crop-preview-wrap">
                    <div class="crop-preview-circle" id="cropPreviewCircle"></div>
                    <div class="crop-hint">
                        <strong>Live preview</strong>
                        Drag to reposition · Scroll/pinch to zoom · Photo will be saved as a circle.
                    </div>
                </div>

                {{-- Zoom slider --}}
                <div class="d-flex align-items-center gap-2 mt-3">
                    <i class="fa fa-search-minus text-muted"></i>
                    <input type="range" id="cropZoomSlider" min="0" max="3" step="0.01" value="0" class="form-range flex-grow-1">
                    <i class="fa fa-search-plus text-muted"></i>
                </div>

                {{-- Rotate --}}
                <div class="d-flex gap-2 mt-2 justify-content-center">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="rotateLeft">
                        <i class="fa fa-rotate-left me-1"></i>Rotate left
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="rotateRight">
                        <i class="fa fa-rotate-right me-1"></i>Rotate right
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="flipH">
                        <i class="fa fa-arrows-h me-1"></i>Flip
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelCropBtn">Cancel</button>
                <button type="button" class="btn btn-primary" id="applyCropBtn">
                    <i class="fa fa-check me-1"></i>Use this crop
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ── Delete Confirm Modal ───────────────────────────────────────────────── --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0">Delete <strong id="deleteMemberName"></strong>? This cannot be undone.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger btn-sm" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scr')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
$(document).ready(function () {

    const BASE = "{{ url('/admin') }}";

    // ── Crop state ──────────────────────────────────────────────────────────
    let cropper       = null;
    let croppedBlob   = null;   // final blob to upload
    let originalFile  = null;   // the raw File selected by user
    let flipState     = 1;      // +1 or -1 for horizontal flip

    // ── Load Table ──────────────────────────────────────────────────────────
    function loadTeams() {
        $.get(`${BASE}/team-management/list`, function (res) {
            let html = '';
            if (!res.length) {
                html = `<tr><td colspan="8" class="text-center text-muted py-4">No team members found. Add your first member!</td></tr>`;
            } else {
                res.forEach((m, i) => {
                    const avatar = m.photo
                        ? `<img src="{{ asset('') }}${m.photo}" class="avatar-img" alt="${m.name}">`
                        : `<div class="avatar-circle">${m.initials}</div>`;

                    const statusBadge = m.status == 1
                        ? `<span class="badge-active">Active</span>`
                        : `<span class="badge-inactive">Inactive</span>`;

                    const toggleIcon  = m.status == 1 ? 'fa-toggle-on text-success' : 'fa-toggle-off text-secondary';
                    const toggleTitle = m.status == 1 ? 'Deactivate' : 'Activate';

                    const designationStyle = m.designation_color
                        ? `style="color:${m.designation_color};font-weight:600;"`
                        : `style="font-weight:600;"`;

                    html += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${avatar}</td>
                        <td class="text-start fw-semibold">${m.name}</td>
                        <td><span ${designationStyle}>${m.designation}</span></td>
                        <td>${m.email || '-'}</td>
                        <td>${m.show_order}</td>
                        <td>${statusBadge}</td>
                        <td>
                            <button class="btn btn-sm btn-info editTeam me-1"
                                    data-id="${m.id}" title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-primary toggleStatus me-1"
                                    data-id="${m.id}" title="${toggleTitle}">
                                <i class="fa ${toggleIcon}"></i>
                            </button>
                            <button class="btn btn-sm btn-danger deleteTeam"
                                    data-id="${m.id}" data-name="${m.name}" title="Delete">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
                });
            }
            $('#teamTable tbody').html(html);
        }).fail(function () {
            toastr.error('Failed to load team members.');
        });
    }

    loadTeams();

    // ── Open Add Modal ──────────────────────────────────────────────────────
    $('#addTeamBtn').click(function () {
        resetForm();
        $('#teamModal .modal-title').text('Add Team Member');
        $('#teamModal').modal('show');
    });

    function resetForm() {
        $('#teamForm')[0].reset();
        $('#teamId').val('');
        $('#t_designation_color').val('#0d6efd');
        croppedBlob  = null;
        originalFile = null;
        flipState    = 1;
        $('#croppedPreviewWrap').addClass('d-none');
        $('#currentPhoto').addClass('d-none');
        $('#t_photo').val('');
    }

    // ── File chosen → open crop modal ──────────────────────────────────────
    $('#t_photo').on('change', function () {
        const file = this.files[0];
        if (!file) return;

        // Validate size (2 MB)
        if (file.size > 10 * 1024 * 1024) {
            toastr.error('Photo must be under 10 MB.');
            $(this).val('');
            return;
        }

        originalFile = file;
        const reader = new FileReader();
        reader.onload = function (e) {
            openCropModal(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    // ── Re-crop button ──────────────────────────────────────────────────────
    $('#reCropBtn').on('click', function () {
        if (!originalFile) return;
        const reader = new FileReader();
        reader.onload = function (e) { openCropModal(e.target.result); };
        reader.readAsDataURL(originalFile);
    });

    // ── Open crop modal ─────────────────────────────────────────────────────
    function openCropModal(src) {
        flipState = 1;
        $('#cropZoomSlider').val(0);
        $('#cropImage').attr('src', src);

        $('#cropModal').modal('show');

        // Init cropper after modal is shown
        $('#cropModal').one('shown.bs.modal', function () {
            if (cropper) { cropper.destroy(); cropper = null; }

            cropper = new Cropper(document.getElementById('cropImage'), {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.85,
                restore: false,
                guides: false,
                center: true,
                highlight: false,
                cropBoxMovable: false,
                cropBoxResizable: false,
                toggleDragModeOnDblclick: false,
                preview: '#cropPreviewCircle',
                ready() {
                    $('#cropZoomSlider').val(0);
                }
            });
        });
    }

    // ── Zoom slider ─────────────────────────────────────────────────────────
    $('#cropZoomSlider').on('input', function () {
        if (cropper) cropper.zoomTo(parseFloat(this.value));
    });

    // Keep slider in sync when user scroll-zooms inside cropper
    $('#cropImage').on('zoom.cropper', function (e) {
        $('#cropZoomSlider').val(e.detail ? e.detail.ratio : 0);
    });

    // ── Rotate / flip ───────────────────────────────────────────────────────
    $('#rotateLeft').on('click',  function () { if (cropper) cropper.rotate(-90); });
    $('#rotateRight').on('click', function () { if (cropper) cropper.rotate(90);  });
    $('#flipH').on('click', function () {
        if (!cropper) return;
        flipState *= -1;
        cropper.scaleX(flipState);
    });

    // ── Cancel crop ─────────────────────────────────────────────────────────
    $('#cancelCropBtn').on('click', function () {
        destroyCropper();
        $('#cropModal').modal('hide');
        // If no previous crop exists, clear the file input too
        if (!croppedBlob) {
            $('#t_photo').val('');
            originalFile = null;
        }
    });

    // ── Apply crop ──────────────────────────────────────────────────────────
    $('#applyCropBtn').on('click', function () {
        if (!cropper) return;

        const canvas = cropper.getCroppedCanvas({
            width: 400,
            height: 400,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        });

        canvas.toBlob(function (blob) {
            croppedBlob = blob;

            // Show preview
            const previewUrl = URL.createObjectURL(blob);
            $('#croppedPreview').attr('src', previewUrl);
            $('#croppedPreviewWrap').removeClass('d-none');

            destroyCropper();
            $('#cropModal').modal('hide');

            // Re-show teamModal in case it was behind
            $('#teamModal').modal('show');

        }, 'image/jpeg', 0.92);
    });

    function destroyCropper() {
        if (cropper) { cropper.destroy(); cropper = null; }
    }

    // ── Save (Add / Edit) ───────────────────────────────────────────────────
    $('#teamForm').submit(function (e) {
        e.preventDefault();

        const fd = new FormData();
        fd.append('_token', '{{ csrf_token() }}');
        fd.append('id',                 $('#teamId').val());
        fd.append('name',               $('#t_name').val());
        fd.append('initials',           $('#t_initials').val());
        fd.append('designation',        $('#t_designation').val());
        fd.append('designation_color',  $('#t_designation_color').val());
        fd.append('bio',                $('#t_bio').val());
        fd.append('email',              $('#t_email').val());
        fd.append('linkedin',           $('#t_linkedin').val());
        fd.append('twitter',            $('#t_twitter').val());
        fd.append('instagram',          $('#t_instagram').val());
        fd.append('show_order',         $('#t_show_order').val());
        fd.append('status',             $('#t_status').val());

        // Attach cropped blob (preferred) or raw file as fallback
        if (croppedBlob) {
            fd.append('photo', croppedBlob, 'photo.jpg');
        } else if ($('#t_photo')[0].files[0]) {
            fd.append('photo', $('#t_photo')[0].files[0]);
        }

        $('#saveTeamBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Saving...');

        $.ajax({
            url: `${BASE}/team-management/save`,
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                toastr.success(res.message || 'Saved successfully');
                $('#teamModal').modal('hide');
                loadTeams();
            },
            error: function (xhr) {
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    Object.values(errors).forEach(e => toastr.error(e[0]));
                } else {
                    toastr.error('Error saving member.');
                }
            },
            complete: function () {
                $('#saveTeamBtn').prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save Member');
            }
        });
    });

    // ── Edit ────────────────────────────────────────────────────────────────
    $(document).on('click', '.editTeam', function () {
        const id = $(this).data('id');

        $.get(`${BASE}/team-management/show/${id}`, function (m) {
            resetForm();
            $('#teamId').val(m.id);
            $('#t_name').val(m.name);
            $('#t_initials').val(m.initials);
            $('#t_designation').val(m.designation);
            $('#t_designation_color').val(m.designation_color || '#0d6efd');
            $('#t_bio').val(m.bio);
            $('#t_email').val(m.email);
            $('#t_linkedin').val(m.linkedin);
            $('#t_twitter').val(m.twitter);
            $('#t_instagram').val(m.instagram);
            $('#t_show_order').val(m.show_order);
            $('#t_status').val(m.status);

            if (m.photo) {
                $('#currentPhotoImg').attr('src', `{{ asset('') }}${m.photo}`);
                $('#currentPhoto').removeClass('d-none');
            }

            $('#teamModal .modal-title').text(`Edit — ${m.name}`);
            $('#teamModal').modal('show');
        }).fail(function () {
            toastr.error('Failed to load member data.');
        });
    });

    // ── Toggle Status ───────────────────────────────────────────────────────
    $(document).on('click', '.toggleStatus', function () {
        const id = $(this).data('id');
        $.post(`${BASE}/team-management/toggle-status`, {
            _token: '{{ csrf_token() }}',
            id: id
        }, function (res) {
            toastr.success(res.message);
            loadTeams();
        }).fail(function () {
            toastr.error('Failed to toggle status.');
        });
    });

    // ── Delete ──────────────────────────────────────────────────────────────
    let deleteId = null;

    $(document).on('click', '.deleteTeam', function () {
        deleteId = $(this).data('id');
        $('#deleteMemberName').text($(this).data('name'));
        $('#deleteModal').modal('show');
    });

    $('#confirmDeleteBtn').click(function () {
        if (!deleteId) return;
        $.post(`${BASE}/team-management/delete`, {
            _token: '{{ csrf_token() }}',
            id: deleteId
        }, function (res) {
            toastr.success(res.message || 'Deleted successfully');
            $('#deleteModal').modal('hide');
            deleteId = null;
            loadTeams();
        }).fail(function () {
            toastr.error('Failed to delete member.');
        });
    });

    // ── Clean up cropper if team modal is closed mid-crop ──────────────────
    $('#teamModal').on('hidden.bs.modal', function () {
        destroyCropper();
    });

});
</script>
@endpush