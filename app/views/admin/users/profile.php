<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <!-- Profile Image -->
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <div class="text-center">
                            <img class="profile-user-img img-fluid img-circle"
                                 src="<?php echo base_url($user->profile_image) ?>"
                                 alt="User profile picture">
                        </div>

                        <h3 class="profile-username text-center"><?php echo getFullName(); ?></h3>

                        <p class="text-muted text-center">Software Engineer</p>

                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b>Username</b> <a class="float-right"><?php echo $user->username ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Email</b> <a class="float-right"><?php echo $user->email ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Phone</b> <a class="float-right"><?php echo $user->phone ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>First Name</b> <a class="float-right"><?php echo $user->first_name ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Last Name</b> <a class="float-right"><?php echo $user->last_name ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Birthday</b> <a class="float-right"><?php echo $user->birthday ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Organization</b> <a class="float-right"><?php echo $user->organization ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Location</b> <a class="float-right"><?php echo $user->location ?></a>
                            </li>
                        </ul>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
            <?php $activeTab = $_SESSION['active_tab'] ?? "#settings" ?>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header p-2">
                        <ul class="nav nav-pills">
                             <li class="nav-item"><a class="nav-link <?php echo $activeTab === '#settings' ? 'active' : '' ?>" href="#settings" data-toggle="tab">Settings</a></li>
                            <li class="nav-item"><a class="nav-link <?php echo $activeTab === '#password' ? 'active' : '' ?>" href="#password" data-toggle="tab">Password</a></li>
                        </ul>
                    </div><!-- /.card-header -->
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="<?php echo $activeTab === '#password' ? 'active' : '' ?> tab-pane" id="password">
                                <form class="form-horizontal" action="<?php echo base_url('/admin/user/update-password')?>" method="post">
                                    <div class="form-group row">
                                        <label for="NewPassword" class="col-sm-2 col-form-label">New Password</label>
                                        <div class="col-sm-10">
                                            <input name="NewPassword" type="password" class="form-control" id="NewPassword" placeholder="Enter New Password">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="ConfirmNewPassword" class="col-sm-2 col-form-label">Confirm Password</label>
                                        <div class="col-sm-10">
                                            <input name="ConfirmNewPassword" type="password" class="form-control" id="ConfirmNewPassword" placeholder="Confirm Password">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="offset-sm-2 col-sm-10">
                                            <button type="submit" class="btn btn-danger">Update Password</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="<?php echo $activeTab === '#settings' ? 'active' : '' ?> tab-pane" id="settings">
                                <form class="form-horizontal" action="<?php echo base_url('/admin/user/update')?>" method="post" enctype="multipart/form-data">
                                    <div class="form-group row">
                                        <label for="Username" class="col-sm-2 col-form-label">Username</label>
                                        <div class="col-sm-10">
                                            <input disabled value="<?php echo $user->username ?>" type="text" class="form-control" id="Username">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="FirstName" class="col-sm-2 col-form-label">First Name</label>
                                        <div class="col-sm-10">
                                            <input value="<?php echo $user->first_name ?>" name="FirstName" type="text" class="form-control" id="FirstName" placeholder="First Name">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="LastName" class="col-sm-2 col-form-label">Last Name</label>
                                        <div class="col-sm-10">
                                            <input value="<?php echo $user->last_name ?>" name="LastName" type="text" class="form-control" id="LastName" placeholder="Last Name">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Email" class="col-sm-2 col-form-label">Email</label>
                                        <div class="col-sm-10">
                                            <input value="<?php echo $user->email ?>" name="Email" type="email" class="form-control" id="Email" placeholder="Email">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Phone" class="col-sm-2 col-form-label">Phone</label>
                                        <div class="col-sm-10">
                                            <input value="<?php echo $user->phone ?>" name="Phone" type="text" class="form-control" id="Phone" placeholder="Phone">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Birthday" class="col-sm-2 col-form-label">Birthday</label>
                                        <div class="col-sm-10">
                                            <input value="<?php echo $user->birthday ?>" name="Birthday" type="date" class="form-control" id="Birthday" placeholder="Birthday">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Organization" class="col-sm-2 col-form-label">Organization</label>
                                        <div class="col-sm-10">
                                            <input value="<?php echo $user->organization ?>" name="Organization" type="text" class="form-control" id="Organization" placeholder="Organization">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Location" class="col-sm-2 col-form-label">Location</label>
                                        <div class="col-sm-10">
                                            <input value="<?php echo $user->location ?>" name="Location" type="text" class="form-control" id="Location" placeholder="Location">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="profile_image" class="col-sm-2 col-form-label">Profile Image</label>
                                        <div class="col-sm-10">
                                            <input name="profile_image" type="file" class="form-control" id="profile_image" placeholder="Profile Image">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="offset-sm-2 col-sm-10">
                                            <button type="submit" class="btn btn-danger">Update Profile</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- /.tab-pane -->
                        </div>
                        <!-- /.tab-content -->
                    </div><!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>

<?php if(isset($_SESSION['message_text']) && isset($_SESSION['message_type'])): ?>
    <?php
    $message = $_SESSION['message_text'];
    $messageType = $_SESSION['message_type']
    ?>
    <script>
        $(document).ready(function() {
            <?php echo "toastr.{$messageType}('{$message}')"?>
        })
    </script>
    <?php
    unset($_SESSION['message_text']);
    unset($_SESSION['message_type']);
    ?>
<?php endif; ?>