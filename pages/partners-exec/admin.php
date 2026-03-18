<?php include '../../includes/header.php'; ?>

<div class="hero">
    <h1>Team & Partners Management</h1>
    <p>Admin Panel - Manage Executives and Partners</p>
</div>

<div class="container container-main">
    <div class="row mb-4">
        <div class="col-12">
            <a href="/" class="btn btn-mvcc-outline">Back to Home</a>
            <a href="index.html" class="btn btn-mvcc-outline">View Team</a>
        </div>
    </div>

    <!-- Executives Section -->
    <div class="row mb-5">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Add/Edit Executive</h4>
                </div>
                <div class="card-body">
                    <form id="execForm" method="POST">
                        <input type="hidden" id="execId" name="execId" value="">
                        
                        <div class="mb-3">
                            <label for="execName" class="form-label">Name *</label>
                            <input type="text" class="form-control" id="execName" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="execRole" class="form-label">Role *</label>
                            <input type="text" class="form-control" id="execRole" name="role" placeholder="e.g., President, VP, Treasurer" required>
                        </div>

                        <div class="mb-3">
                            <label for="execBio" class="form-label">Bio</label>
                            <textarea class="form-control" id="execBio" name="bio" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="execPhoto" class="form-label">Photo URL</label>
                            <input type="text" class="form-control" id="execPhoto" name="photo_url" placeholder="/assets/img/executives/photo.jpg">
                        </div>

                        <div class="mb-3">
                            <label for="execOrder" class="form-label">Display Order</label>
                            <input type="number" class="form-control" id="execOrder" name="display_order" value="0">
                        </div>

                        <button type="submit" class="btn btn-mvcc" id="execSubmitBtn">Add Executive</button>
                        <button type="button" class="btn btn-secondary" onclick="resetExecForm()">Reset</button>
                    </form>
                    <div id="execMessage" class="mt-3"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Executives List</h4>
                </div>
                <div class="card-body">
                    <div id="executivesList">
                        <p class="text-muted">Loading...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Partners Section -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Add/Edit Partner</h4>
                </div>
                <div class="card-body">
                    <form id="partnerForm" method="POST">
                        <input type="hidden" id="partnerId" name="partnerId" value="">
                        
                        <div class="mb-3">
                            <label for="partnerName" class="form-label">Partner Name *</label>
                            <input type="text" class="form-control" id="partnerName" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="partnerLogo" class="form-label">Logo URL</label>
                            <input type="text" class="form-control" id="partnerLogo" name="logo_url">
                        </div>

                        <div class="mb-3">
                            <label for="partnerWebsite" class="form-label">Website URL</label>
                            <input type="url" class="form-control" id="partnerWebsite" name="website_url">
                        </div>

                        <div class="mb-3">
                            <label for="partnerDesc" class="form-label">Description</label>
                            <textarea class="form-control" id="partnerDesc" name="description" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-mvcc" id="partnerSubmitBtn">Add Partner</button>
                        <button type="button" class="btn btn-secondary" onclick="resetPartnerForm()">Reset</button>
                    </form>
                    <div id="partnerMessage" class="mt-3"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Partners List</h4>
                </div>
                <div class="card-body">
                    <div id="partnersList">
                        <p class="text-muted">Loading...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../../assets/js/team-admin.js"></script>

<?php include '../../includes/footer.php'; ?>
