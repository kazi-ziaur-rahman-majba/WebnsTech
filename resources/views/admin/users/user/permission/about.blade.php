<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#abouts" aria-expanded="true" aria-controls="abouts">
            <label class="form-check-label" for="abouts">
                About
            </label>
        </button>
    </h2>
    <div id="abouts" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
        <div class="accordion-body">

            <div class="row ms-1">
                <div class="form-check col-md-12">
                    <input class="form-check-input" type="checkbox" id="abouts_all" value="abouts_all" name="permission[abouts_all]" />
                    <label class="form-check-label" for="abouts_all">About All</label>
                </div>
            </div>

            <div class="row mx-1">
                <ul>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="about_details_all" value="about_details_all"
                                   name="permission[abouts_all][about_details_all]" data-checkem-parent="permission[abouts_all]"
                                {{ (json_decode($user->permission) && in_array('about_details_all', json_decode($user->permission, true)['abouts_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="about_details_all">About All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="about_manage" id="about_manage"
                                           name="permission[abouts_all][about_details_all][about_manage]" data-checkem-parent="permission[abouts_all][about_details_all]"
                                        {{ (json_decode($user->permission) && in_array('about_manage', json_decode($user->permission, true)['abouts_all']['about_details_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="about_manage"> Manage About</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="about_detail" id="about_detail"
                                           name="permission[abouts_all][about_details_all][about_detail]" data-checkem-parent="permission[abouts_all][about_details_all]"
                                        {{ (json_decode($user->permission) && in_array('about_detail', json_decode($user->permission, true)['abouts_all']['about_details_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="about_detail">About Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="about_create" id="about_create"
                                           name="permission[abouts_all][about_details_all][about_create]" data-checkem-parent="permission[abouts_all][about_details_all]"
                                        {{ (json_decode($user->permission) && in_array('about_create', json_decode($user->permission, true)['abouts_all']['about_details_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="about_create">About Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="about_edit" id="about_edit"
                                           name="permission[abouts_all][about_details_all][about_edit]" data-checkem-parent="permission[abouts_all][about_details_all]"
                                        {{ (json_decode($user->permission) && in_array('about_edit', json_decode($user->permission, true)['abouts_all']['about_details_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="about_edit">About edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="about_status" id="about_status"
                                           name="permission[abouts_all][about_details_all][about_status]" data-checkem-parent="permission[abouts_all][about_details_all]"
                                        {{ (json_decode($user->permission) && in_array('about_status', json_decode($user->permission, true)['abouts_all']['about_details_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="about_status">About Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="about_delete" id="about_delete"
                                           name="permission[abouts_all][about_details_all][about_delete]" data-checkem-parent="permission[abouts_all][about_details_all]"
                                        {{ (json_decode($user->permission) && in_array('about_delete', json_decode($user->permission, true)['abouts_all']['about_details_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="about_delete">About Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</div>



