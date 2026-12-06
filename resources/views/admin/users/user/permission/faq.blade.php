<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq" aria-expanded="true" aria-controls="faq">
            <label class="form-check-label" for="faq">
                FAQ
            </label>
        </button>
    </h2>
    <div id="faq" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
        <div class="accordion-body">

            <div class="row ms-1">
                <div class="form-check col-md-12">
                    <input class="form-check-input" type="checkbox" id="faqs_all" value="faqs_all" name="permission[faqs_all]" />
                    <label class="form-check-label" for="faqs_all">FAQ All</label>
                </div>
            </div>

            <div class="row mx-1">
                <ul>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="faq_categories_all" value="faq_categories_all"
                                   name="permission[faqs_all][faq_categories_all]" data-checkem-parent="permission[faqs_all]"
                                {{ (json_decode($user->permission) && in_array('faq_categories_all', json_decode($user->permission, true)['faqs_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="faq_categories_all">FAQ Category All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_manage" id="category_manage"
                                           name="permission[faqs_all][faq_categories_all][category_manage]" data-checkem-parent="permission[faqs_all][faq_categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_manage', json_decode($user->permission, true)['faqs_all']['faq_categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_manage"> Manage Category</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_detail" id="category_detail"
                                           name="permission[faqs_all][faq_categories_all][category_detail]" data-checkem-parent="permission[faqs_all][faq_categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_detail', json_decode($user->permission, true)['faqs_all']['faq_categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_detail">Category Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_create" id="category_create"
                                           name="permission[faqs_all][faq_categories_all][category_create]" data-checkem-parent="permission[faqs_all][faq_categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_create', json_decode($user->permission, true)['faqs_all']['faq_categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_create">Category Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_edit" id="category_edit"
                                           name="permission[faqs_all][faq_categories_all][category_edit]" data-checkem-parent="permission[faqs_all][faq_categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_edit', json_decode($user->permission, true)['faqs_all']['faq_categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_edit">Category edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_status" id="category_status"
                                           name="permission[faqs_all][faq_categories_all][category_status]" data-checkem-parent="permission[faqs_all][faq_categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_status', json_decode($user->permission, true)['faqs_all']['faq_categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_status">Category Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_delete" id="category_delete"
                                           name="permission[faqs_all][faq_categories_all][category_delete]" data-checkem-parent="permission[faqs_all][faq_categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_delete', json_decode($user->permission, true)['faqs_all']['faq_categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_delete">Category Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="main_faqs_all" value="main_faqs_all"
                                   name="permission[faqs_all][main_faqs_all]" data-checkem-parent="permission[faqs_all]"
                                {{ (json_decode($user->permission) && in_array('main_faqs_all', json_decode($user->permission, true)['faqs_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="main_faqs_all">FAQ All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="faq_manage" id="faq_manage"
                                           name="permission[faqs_all][main_faqs_all][faq_manage]" data-checkem-parent="permission[faqs_all][main_faqs_all]"
                                        {{ (json_decode($user->permission) && in_array('faq_manage', json_decode($user->permission, true)['faqs_all']['main_faqs_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="faq_manage"> Manage FAQ</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="faq_detail" id="faq_detail"
                                           name="permission[faqs_all][main_faqs_all][faq_detail]" data-checkem-parent="permission[faqs_all][main_faqs_all]"
                                        {{ (json_decode($user->permission) && in_array('faq_detail', json_decode($user->permission, true)['faqs_all']['main_faqs_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="faq_detail">FAQ Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="faq_create" id="faq_create"
                                           name="permission[faqs_all][main_faqs_all][faq_create]" data-checkem-parent="permission[faqs_all][main_faqs_all]"
                                        {{ (json_decode($user->permission) && in_array('faq_create', json_decode($user->permission, true)['faqs_all']['main_faqs_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="faq_create">FAQ Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="faq_edit" id="faq_edit"
                                           name="permission[faqs_all][main_faqs_all][faq_edit]" data-checkem-parent="permission[faqs_all][main_faqs_all]"
                                        {{ (json_decode($user->permission) && in_array('faq_edit', json_decode($user->permission, true)['faqs_all']['main_faqs_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="faq_edit">FAQ edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="faq_status" id="faq_status"
                                           name="permission[faqs_all][main_faqs_all][faq_status]" data-checkem-parent="permission[faqs_all][main_faqs_all]"
                                        {{ (json_decode($user->permission) && in_array('faq_status', json_decode($user->permission, true)['faqs_all']['main_faqs_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="faq_status">FAQ Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="faq_delete" id="faq_delete"
                                           name="permission[faqs_all][main_faqs_all][faq_delete]" data-checkem-parent="permission[faqs_all][main_faqs_all]"
                                        {{ (json_decode($user->permission) && in_array('faq_delete', json_decode($user->permission, true)['faqs_all']['main_faqs_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="faq_delete">FAQ Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</div>



