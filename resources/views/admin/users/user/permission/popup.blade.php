<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#popups" aria-expanded="true" aria-controls="popups">
            <label class="form-check-label" for="popups">
                Popup
            </label>
        </button>
    </h2>
    <div id="popups" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
        <div class="accordion-body">

            <div class="row ms-1">
                <div class="form-check col-md-12">
                    <input class="form-check-input" type="checkbox" id="popups_all" value="popups_all" name="permission[popups_all]"
                        {{--                                                                {{ (json_decode($user->permission) && in_array('popups_all', json_decode($user->permission, true) ?? [])) ? 'checked' : '' }} --}}
                    />
                    <label class="form-check-label" for="popups_all">Popup All</label>
                </div>
            </div>

            <div class="row mx-1">
                <ul>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="campaign" value="campaign"
                                   name="permission[popups_all][campaign]" data-checkem-parent="permission[popups_all]"
                                {{ (json_decode($user->permission) && in_array('campaign', json_decode($user->permission, true)['popups_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="campaign">Popup Campaign All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="campaign_manage" id="campaign_manage"
                                           name="permission[popups_all][campaign][campaign_manage]" data-checkem-parent="permission[popups_all][campaign]"
                                        {{ (json_decode($user->permission) && in_array('campaign_manage', json_decode($user->permission, true)['popups_all']['campaign'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="campaign_manage"> Manage Campaign</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="campaign_detail" id="campaign_detail"
                                           name="permission[popups_all][campaign][campaign_detail]" data-checkem-parent="permission[popups_all][campaign]"
                                        {{ (json_decode($user->permission) && in_array('campaign_detail', json_decode($user->permission, true)['popups_all']['campaign'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="campaign_detail">Campaign Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="campaign_create" id="campaign_create"
                                           name="permission[popups_all][campaign][campaign_create]" data-checkem-parent="permission[popups_all][campaign]"
                                        {{ (json_decode($user->permission) && in_array('campaign_create', json_decode($user->permission, true)['popups_all']['campaign'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="campaign_create">Campaign Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="campaign_edit" id="campaign_edit"
                                           name="permission[popups_all][campaign][campaign_edit]" data-checkem-parent="permission[popups_all][campaign]"
                                        {{ (json_decode($user->permission) && in_array('campaign_edit', json_decode($user->permission, true)['popups_all']['campaign'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="campaign_edit">Campaign edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="campaign_status" id="campaign_status"
                                           name="permission[popups_all][campaign][campaign_status]" data-checkem-parent="permission[popups_all][campaign]"
                                        {{ (json_decode($user->permission) && in_array('campaign_status', json_decode($user->permission, true)['popups_all']['campaign'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="campaign_status">Campaign Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="campaign_delete" id="campaign_delete"
                                           name="permission[popups_all][campaign][campaign_delete]" data-checkem-parent="permission[popups_all][campaign]"
                                        {{ (json_decode($user->permission) && in_array('campaign_delete', json_decode($user->permission, true)['popups_all']['campaign'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="campaign_delete">Campaign Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="single_popup" value="single_popup"
                                   name="permission[popups_all][single_popup]" data-checkem-parent="permission[popups_all]"
                                {{ (json_decode($user->permission) && in_array('single_popup', json_decode($user->permission, true)['popups_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="single_popup">Single Popup All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="single_popup_manage" id="single_popup_manage"
                                           name="permission[popups_all][single_popup][single_popup_manage]" data-checkem-parent="permission[popups_all][single_popup]"
                                        {{ (json_decode($user->permission) && in_array('single_popup_manage', json_decode($user->permission, true)['popups_all']['single_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="single_popup_manage">Manage Single Popup</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="single_popup_detail" id="single_popup_detail"
                                           name="permission[popups_all][single_popup][single_popup_detail]" data-checkem-parent="permission[popups_all][single_popup]"
                                        {{ (json_decode($user->permission) && in_array('single_popup_detail', json_decode($user->permission, true)['popups_all']['single_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="single_popup_detail">Single Popup Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="single_popup_create" id="single_popup_create"
                                           name="permission[popups_all][single_popup][single_popup_create]" data-checkem-parent="permission[popups_all][single_popup]"
                                        {{ (json_decode($user->permission) && in_array('single_popup_create', json_decode($user->permission, true)['popups_all']['single_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="single_popup_create">Single Popup Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="single_popup_edit" id="single_popup_edit"
                                           name="permission[popups_all][single_popup][single_popup_edit]" data-checkem-parent="permission[popups_all][single_popup]"
                                        {{ (json_decode($user->permission) && in_array('single_popup_edit', json_decode($user->permission, true)['popups_all']['single_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="single_popup_edit">Single Popup edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="single_popup_status" id="single_popup_status"
                                           name="permission[popups_all][single_popup][single_popup_status]" data-checkem-parent="permission[popups_all][single_popup]"
                                        {{ (json_decode($user->permission) && in_array('single_popup_status', json_decode($user->permission, true)['popups_all']['single_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="single_popup_status">Single Popup Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="single_popup_delete" id="single_popup_delete"
                                           name="permission[popups_all][single_popup][single_popup_delete]" data-checkem-parent="permission[popups_all][single_popup]"
                                        {{ (json_decode($user->permission) && in_array('single_popup_delete', json_decode($user->permission, true)['popups_all']['single_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="single_popup_delete">Single Popup Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="multiple_popup" value="multiple_popup" name="permission[popups_all][multiple_popup]" data-checkem-parent="permission[popups_all]"
                                {{ (json_decode($user->permission, true) && is_array(json_decode($user->permission, true)['popups_all'] ?? [] ? 'checked' : '') && in_array('multiple_popup', json_decode($user->permission, true)['popups_all'])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="multiple_popup">Multiple Popup All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="multiple_popup_manage" value="multiple_popup_manage" name="permission[popups_all][multiple_popup][multiple_popup_manage]" data-checkem-parent="permission[popups_all][multiple_popup]"
                                        {{ (json_decode($user->permission) && in_array('multiple_popup_manage', json_decode($user->permission, true)['popups_all']['multiple_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="multiple_popup_manage">Manage Multiple Popup</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="multiple_popup_detail" value="multiple_popup_detail" name="permission[popups_all][multiple_popup][multiple_popup_detail]" data-checkem-parent="permission[popups_all][multiple_popup]"
                                        {{ (json_decode($user->permission) && in_array('multiple_popup_detail', json_decode($user->permission, true)['popups_all']['multiple_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="multiple_popup_detail">Multiple Popup Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="multiple_popup_create" value="multiple_popup_create" name="permission[popups_all][multiple_popup][multiple_popup_create]" data-checkem-parent="permission[popups_all][multiple_popup]"
                                        {{ (json_decode($user->permission) && in_array('multiple_popup_create', json_decode($user->permission, true)['popups_all']['multiple_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="multiple_popup_create">Multiple Popup Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="multiple_popup_edit" value="multiple_popup_edit" name="permission[popups_all][multiple_popup][multiple_popup_edit]" data-checkem-parent="permission[popups_all][multiple_popup]"
                                        {{ (json_decode($user->permission) && in_array('multiple_popup_edit', json_decode($user->permission, true)['popups_all']['multiple_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="multiple_popup_edit">Multiple Popup edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="multiple_popup_status" value="multiple_popup_status" name="permission[popups_all][multiple_popup][multiple_popup_status]" data-checkem-parent="permission[popups_all][multiple_popup]"
                                        {{ (json_decode($user->permission) && in_array('multiple_popup_status', json_decode($user->permission, true)['popups_all']['multiple_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="multiple_popup_status">Multiple Popup Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="multiple_popup_first_status" value="multiple_popup_first_status" name="permission[popups_all][multiple_popup][multiple_popup_first_status]" data-checkem-parent="permission[popups_all][multiple_popup]"
                                        {{ (json_decode($user->permission) && in_array('multiple_popup_first_status', json_decode($user->permission, true)['popups_all']['multiple_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="multiple_popup_first_status">Multiple Popup First Slide Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="multiple_popup_delete" value="multiple_popup_delete" name="permission[popups_all][multiple_popup][multiple_popup_delete]" data-checkem-parent="permission[popups_all][multiple_popup]"
                                        {{ (json_decode($user->permission) && in_array('multiple_popup_delete', json_decode($user->permission, true)['popups_all']['multiple_popup'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="multiple_popup_delete">Multiple Popup Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</div>



