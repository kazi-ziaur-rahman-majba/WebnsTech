<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#gallery" aria-expanded="true" aria-controls="gallery">
            <label class="form-check-label" for="gallery">
                Gallery
            </label>
        </button>
    </h2>
    <div id="gallery" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
        <div class="accordion-body">

            <div class="row ms-1">
                <div class="form-check col-md-12">
                    <input class="form-check-input" type="checkbox" id="gallery_all" value="gallery_all" name="permission[gallery_all]"
                        {{-- {{ (json_decode($user->permission) && in_array('career_all', json_decode($user->permission, true) ?? [])) ? 'checked' : '' }} --}}
                    />
                    <label class="form-check-label" for="gallery_all">Gallery All</label>
                </div>
            </div>

            <div class="row mx-1">
                <ul>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="gallery_category" value="gallery_category"
                                   name="permission[gallery_all][gallery_category]" data-checkem-parent="permission[gallery_all]"
                                {{ (json_decode($user->permission) && in_array('gallery_category', json_decode($user->permission, true)['gallery_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="gallery_category"> Category All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_manage" id="category_manage"
                                           name="permission[gallery_all][gallery_category][category_manage]" data-checkem-parent="permission[gallery_all][gallery_category]"
                                        {{ (json_decode($user->permission) && in_array('category_manage', json_decode($user->permission, true)['gallery_all']['gallery_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_manage"> Manage Category</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_detail" id="category_detail"
                                           name="permission[gallery_all][gallery_category][category_detail]" data-checkem-parent="permission[gallery_all][gallery_category]"
                                        {{ (json_decode($user->permission) && in_array('category_detail', json_decode($user->permission, true)['gallery_all']['gallery_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_detail">Category Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_create" id="category_create"
                                           name="permission[gallery_all][gallery_category][category_create]" data-checkem-parent="permission[gallery_all][gallery_category]"
                                        {{ (json_decode($user->permission) && in_array('category_create', json_decode($user->permission, true)['gallery_all']['gallery_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_create">Category Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_edit" id="category_edit"
                                           name="permission[gallery_all][gallery_category][category_edit]" data-checkem-parent="permission[gallery_all][gallery_category]"
                                        {{ (json_decode($user->permission) && in_array('category_edit', json_decode($user->permission, true)['gallery_all']['gallery_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_edit">Category edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_status" id="category_status"
                                           name="permission[gallery_all][gallery_category][category_status]" data-checkem-parent="permission[gallery_all][gallery_category]"
                                        {{ (json_decode($user->permission) && in_array('category_status', json_decode($user->permission, true)['gallery_all']['gallery_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_status">Category Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_delete" id="category_delete"
                                           name="permission[gallery_all][gallery_category][category_delete]" data-checkem-parent="permission[gallery_all][gallery_category]"
                                        {{ (json_decode($user->permission) && in_array('category_delete', json_decode($user->permission, true)['gallery_all']['gallery_category'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_delete">Category Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="gallery" value="gallery"
                                   name="permission[gallery_all][gallery]" data-checkem-parent="permission[gallery_all]"
                                {{ (json_decode($user->permission) && in_array('gallery', json_decode($user->permission, true)['gallery_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="gallery">Gallery Image All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="gallery_manage" id="gallery_manage"
                                           name="permission[gallery_all][gallery][gallery_manage]" data-checkem-parent="permission[gallery_all][gallery]"
                                        {{ (json_decode($user->permission) && in_array('gallery_manage', json_decode($user->permission, true)['gallery_all']['gallery'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="gallery_manage">Manage Gallery</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="gallery_detail" id="gallery_detail"
                                           name="permission[gallery_all][gallery][gallery_detail]" data-checkem-parent="permission[gallery_all][gallery]"
                                        {{ (json_decode($user->permission) && in_array('gallery_detail', json_decode($user->permission, true)['gallery_all']['gallery'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="gallery_detail">Gallery Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="gallery_create" id="gallery_create"
                                           name="permission[gallery_all][gallery][gallery_create]" data-checkem-parent="permission[gallery_all][gallery]"
                                        {{ (json_decode($user->permission) && in_array('gallery_create', json_decode($user->permission, true)['gallery_all']['gallery'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="gallery_create">Gallery Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="gallery_edit" id="gallery_edit"
                                           name="permission[gallery_all][gallery][gallery_edit]" data-checkem-parent="permission[gallery_all][gallery]"
                                        {{ (json_decode($user->permission) && in_array('gallery_edit', json_decode($user->permission, true)['gallery_all']['gallery'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="gallery_edit">Gallery edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="gallery_status" id="gallery_status"
                                           name="permission[gallery_all][gallery][gallery_status]" data-checkem-parent="permission[gallery_all][gallery]"
                                        {{ (json_decode($user->permission) && in_array('gallery_status', json_decode($user->permission, true)['gallery_all']['gallery'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="gallery_status">Gallery Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="gallery_delete" id="gallery_delete"
                                           name="permission[gallery_all][gallery][gallery_delete]" data-checkem-parent="permission[gallery_all][gallery]"
                                        {{ (json_decode($user->permission) && in_array('gallery_delete', json_decode($user->permission, true)['gallery_all']['gallery'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="gallery_delete">Gallery Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>


