
<div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Form Add Group</h1>
                    <div class="card">
                       <form action="<?php echo site_url('groups/add') ?>" method="post">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="exampleInputUsername">Username</label>
                                    <input type="text" class="form-control form-control-user"
                                        id="exampleInputUsername" placeholder="Username" name="name">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputPassword">Description</label>
                                    <input type="text" placeholder="Description" class="form-control" id="exampleInputDescription" name="description" aria-describedby="passwordHelp">
                                </div>
                            <div class="card-footer">
                                <button type="submit" name="submit" value="submit" class="btn btn-primary btn-user btn-block">
                                            Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>