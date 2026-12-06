<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#event" aria-expanded="true" aria-controls="event">
            <label class="form-check-label" for="event">
                Event
            </label>
        </button>
    </h2>
    <div id="event" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
        <div class="accordion-body">

            <div class="row ms-1">
                <div class="form-check col-md-12">
                    <input class="form-check-input" type="checkbox" id="event_all" value="event_all" name="permission[event_all]" />
                    <label class="form-check-label" for="event_all">Event All</label>
                </div>
            </div>

            <div class="row mx-1">
                <ul>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="event_category" value="event_category" name="permission[event_all][event_category]" data-checkem-parent="permission[event_all]"
                                {{ (json_decode($user->permission) && in_array('event_category', json_decode($user->permission, true)['event_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="event_category">Event Category All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_manage" id="category_manage"
                                           name="permission[event_all][event_category][category_manage]" data-checkem-parent="permission[event_all][event_category]"
                                        {{ (json_decode($user->permission) && in_array('category_manage', json_decode($user->permission, true)['event_all']['event_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_manage"> Manage Category</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_detail" id="category_detail"
                                           name="permission[event_all][event_category][category_detail]" data-checkem-parent="permission[event_all][event_category]"
                                        {{ (json_decode($user->permission) && in_array('category_detail', json_decode($user->permission, true)['event_all']['event_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_detail">Category Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_create" id="category_create"
                                           name="permission[event_all][event_category][category_create]" data-checkem-parent="permission[event_all][event_category]"
                                        {{ (json_decode($user->permission) && in_array('category_create', json_decode($user->permission, true)['event_all']['event_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_create">Category Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_edit" id="category_edit"
                                           name="permission[event_all][event_category][category_edit]" data-checkem-parent="permission[event_all][event_category]"
                                        {{ (json_decode($user->permission) && in_array('category_edit', json_decode($user->permission, true)['event_all']['event_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_edit">Category edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_status" id="category_status"
                                           name="permission[event_all][event_category][category_status]" data-checkem-parent="permission[event_all][event_category]"
                                        {{ (json_decode($user->permission) && in_array('category_status', json_decode($user->permission, true)['event_all']['event_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_status">Category Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_delete" id="category_delete"
                                           name="permission[event_all][event_category][category_delete]" data-checkem-parent="permission[event_all][event_category]"
                                        {{ (json_decode($user->permission) && in_array('category_delete', json_decode($user->permission, true)['event_all']['event_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_delete">Category Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="events" value="events" name="permission[event_all][events]" data-checkem-parent="permission[event_all]"
                                {{ (json_decode($user->permission) && in_array('events', json_decode($user->permission, true)['event_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="events">Events All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="event_manage" id="event_manage"
                                           name="permission[event_all][events][event_manage]" data-checkem-parent="permission[event_all][events]"
                                        {{ (json_decode($user->permission) && in_array('event_manage', json_decode($user->permission, true)['event_all']['events'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="event_manage">Manage Event</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="event_detail" id="event_detail"
                                           name="permission[event_all][events][event_detail]" data-checkem-parent="permission[event_all][events]"
                                        {{ (json_decode($user->permission) && in_array('event_detail', json_decode($user->permission, true)['event_all']['events'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="event_detail">Event Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="event_create" id="event_create"
                                           name="permission[event_all][events][event_create]" data-checkem-parent="permission[event_all][events]"
                                        {{ (json_decode($user->permission) && in_array('event_create', json_decode($user->permission, true)['event_all']['events'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="event_create">Event Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="event_edit" id="event_edit"
                                           name="permission[event_all][events][event_edit]" data-checkem-parent="permission[event_all][events]"
                                        {{ (json_decode($user->permission) && in_array('event_edit', json_decode($user->permission, true)['event_all']['events'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="event_edit">Event edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="event_status" id="event_status"
                                           name="permission[event_all][events][event_status]" data-checkem-parent="permission[event_all][events]"
                                        {{ (json_decode($user->permission) && in_array('event_status', json_decode($user->permission, true)['event_all']['events'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="event_status">Event Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="event_popular_status" id="event_popular_status"
                                           name="permission[event_all][events][event_popular_status]" data-checkem-parent="permission[event_all][events]"
                                        {{ (json_decode($user->permission) && in_array('event_popular_status', json_decode($user->permission, true)['event_all']['events'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="event_popular_status">More Event Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="event_delete" id="event_delete"
                                           name="permission[event_all][events][event_delete]" data-checkem-parent="permission[event_all][events]"
                                        {{ (json_decode($user->permission) && in_array('event_delete', json_decode($user->permission, true)['event_all']['events'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="event_delete">Event Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
{{--                    <li>--}}
{{--                        <div class="form-check">--}}
{{--                            <input class="form-check-input" type="checkbox" id="event_gallery" value="event_gallery" name="permission[event_all][event_gallery]" data-checkem-parent="permission[event_all]"--}}
{{--                                {{ (json_decode($user->permission, true) && is_array(json_decode($user->permission, true)['event_all'] ?? [] ? 'checked' : '') && in_array('event_gallery', json_decode($user->permission, true)['event_all'])) ? 'checked' : '' }} />--}}
{{--                            <label class="form-check-label" for="event_gallery">Event Gallery Image All</label>--}}
{{--                        </div>--}}
{{--                        <ul class="row d-flex col-12">--}}
{{--                            <li class="col-4">--}}
{{--                                <div class="form-check form-check-inline">--}}
{{--                                    <input class="form-check-input" type="checkbox" id="event_gallery_manage" value="event_gallery_manage" name="permission[event_all][event_gallery][event_gallery_manage]" data-checkem-parent="permission[event_all][event_gallery]"--}}
{{--                                        {{ (json_decode($user->permission) && in_array('event_gallery_manage', json_decode($user->permission, true)['event_all']['event_gallery'] ?? [])) ? 'checked' : '' }} />--}}
{{--                                    <label class="form-check-label" for="event_gallery_manage">Manage Event Gallery Image</label>--}}
{{--                                </div>--}}
{{--                            </li>--}}
{{--                            <li class="col-4">--}}
{{--                                <div class="form-check form-check-inline">--}}
{{--                                    <input class="form-check-input" type="checkbox" id="event_gallery_detail" value="event_gallery_detail" name="permission[event_all][event_gallery][event_gallery_detail]" data-checkem-parent="permission[event_all][event_gallery]"--}}
{{--                                        {{ (json_decode($user->permission) && in_array('event_gallery_detail', json_decode($user->permission, true)['event_all']['event_gallery'] ?? [])) ? 'checked' : '' }} />--}}
{{--                                    <label class="form-check-label" for="event_gallery_detail">Event Gallery Image Detail</label>--}}
{{--                                </div>--}}
{{--                            </li>--}}
{{--                            <li class="col-4">--}}
{{--                                <div class="form-check form-check-inline">--}}
{{--                                    <input class="form-check-input" type="checkbox" id="event_gallery_create" value="event_gallery_create" name="permission[event_all][event_gallery][event_gallery_create]" data-checkem-parent="permission[event_all][event_gallery]"--}}
{{--                                        {{ (json_decode($user->permission) && in_array('event_gallery_create', json_decode($user->permission, true)['event_all']['event_gallery'] ?? [])) ? 'checked' : '' }} />--}}
{{--                                    <label class="form-check-label" for="event_gallery_create">Event Gallery Image Create</label>--}}
{{--                                </div>--}}
{{--                            </li>--}}
{{--                            <li class="col-4">--}}
{{--                                <div class="form-check form-check-inline">--}}
{{--                                    <input class="form-check-input" type="checkbox" id="event_gallery_edit" value="event_gallery_edit" name="permission[event_all][event_gallery][event_gallery_edit]" data-checkem-parent="permission[event_all][event_gallery]"--}}
{{--                                        {{ (json_decode($user->permission) && in_array('event_gallery_edit', json_decode($user->permission, true)['event_all']['event_gallery'] ?? [])) ? 'checked' : '' }} />--}}
{{--                                    <label class="form-check-label" for="event_gallery_edit">Event Gallery Image edit</label>--}}
{{--                                </div>--}}
{{--                            </li>--}}
{{--                            <li class="col-4">--}}
{{--                                <div class="form-check form-check-inline">--}}
{{--                                    <input class="form-check-input" type="checkbox" id="event_gallery_status" value="event_gallery_status" name="permission[event_all][event_gallery][event_gallery_status]" data-checkem-parent="permission[event_all][event_gallery]"--}}
{{--                                        {{ (json_decode($user->permission) && in_array('event_gallery_status', json_decode($user->permission, true)['event_all']['event_gallery'] ?? [])) ? 'checked' : '' }} />--}}
{{--                                    <label class="form-check-label" for="event_gallery_status">Event Gallery Image Status</label>--}}
{{--                                </div>--}}
{{--                            </li>--}}
{{--                            <li class="col-4">--}}
{{--                                <div class="form-check form-check-inline">--}}
{{--                                    <input class="form-check-input" type="checkbox" id="event_gallery_delete" value="event_gallery_delete" name="permission[event_all][event_gallery][event_gallery_delete]" data-checkem-parent="permission[event_all][event_gallery]"--}}
{{--                                        {{ (json_decode($user->permission) && in_array('event_gallery_delete', json_decode($user->permission, true)['event_all']['event_gallery'] ?? [])) ? 'checked' : '' }} />--}}
{{--                                    <label class="form-check-label" for="event_gallery_delete">Event Gallery Image Delete</label>--}}
{{--                                </div>--}}
{{--                            </li>--}}
{{--                        </ul>--}}
{{--                    </li>--}}
                </ul>
            </div>

        </div>
    </div>
</div>


