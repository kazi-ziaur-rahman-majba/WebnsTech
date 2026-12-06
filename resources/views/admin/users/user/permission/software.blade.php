<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#software" aria-expanded="true" aria-controls="software">
            <label class="form-check-label" for="software">
                Software
            </label>
        </button>
    </h2>
    <div id="software" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
        <div class="accordion-body">

            <div class="row ms-1">
                <div class="form-check col-md-12">
                    <input class="form-check-input" type="checkbox" id="software_all" value="software_all" name="permission[software_all]" />
                    <label class="form-check-label" for="software_all">Software All</label>
                </div>
            </div>

            <div class="row mx-1">
                <ul>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="softwares" value="softwares" name="permission[software_all][softwares]" data-checkem-parent="permission[software_all]"
                                {{ (json_decode($user->permission) && in_array('softwares', json_decode($user->permission, true)['software_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="softwares">Software All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="software_manage" id="software_manage"
                                           name="permission[software_all][softwares][software_manage]" data-checkem-parent="permission[software_all][softwares]"
                                        {{ (json_decode($user->permission) && in_array('software_manage', json_decode($user->permission, true)['software_all']['softwares'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="software_manage">Manage Software</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="software_detail" id="software_detail"
                                           name="permission[software_all][softwares][software_detail]" data-checkem-parent="permission[software_all][softwares]"
                                        {{ (json_decode($user->permission) && in_array('software_detail', json_decode($user->permission, true)['software_all']['softwares'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="software_detail">Software Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="software_create" id="software_create"
                                           name="permission[software_all][softwares][software_create]" data-checkem-parent="permission[software_all][softwares]"
                                        {{ (json_decode($user->permission) && in_array('software_create', json_decode($user->permission, true)['software_all']['softwares'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="software_create">Software Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="software_edit" id="software_edit"
                                           name="permission[software_all][softwares][software_edit]" data-checkem-parent="permission[software_all][softwares]"
                                        {{ (json_decode($user->permission) && in_array('software_edit', json_decode($user->permission, true)['software_all']['softwares'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="software_edit">Software edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="software_status" id="software_status"
                                           name="permission[software_all][softwares][software_status]" data-checkem-parent="permission[software_all][softwares]"
                                        {{ (json_decode($user->permission) && in_array('software_status', json_decode($user->permission, true)['software_all']['softwares'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="software_status">Software Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="software_popular_status" id="software_popular_status"
                                           name="permission[software_all][softwares][software_popular_status]" data-checkem-parent="permission[software_all][softwares]"
                                        {{ (json_decode($user->permission) && in_array('software_popular_status', json_decode($user->permission, true)['software_all']['softwares'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="software_popular_status">Popular Software Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="software_delete" id="software_delete"
                                           name="permission[software_all][softwares][software_delete]" data-checkem-parent="permission[software_all][softwares]"
                                        {{ (json_decode($user->permission) && in_array('software_delete', json_decode($user->permission, true)['software_all']['softwares'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="software_delete">Software Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</div>


