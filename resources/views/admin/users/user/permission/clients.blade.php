<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#clients" aria-expanded="true" aria-controls="clients">
            <label class="form-check-label" for="clients">
                Clients
            </label>
        </button>
    </h2>
    <div id="clients" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
        <div class="accordion-body">

            <div class="row ms-1">
                <div class="form-check col-md-12">
                    <input class="form-check-input" type="checkbox" id="clients_all" value="clients_all" name="permission[clients_all]" />
                    <label class="form-check-label" for="clients_all">Clients All</label>
                    <label class="d-block mt-2">
                        <input type="checkbox" value="client_manage" name="permission[clients_all][client_manage]"
                            data-checkem-parent="permission[clients_all]"
                            @checked(data_get(json_decode($user->permission ?? '{}', true), 'clients_all.client_manage') === 'client_manage')>
                        Manage client records
                    </label>
                </div>
            </div>

            <div class="row mx-1">
                <ul>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="categories_all" value="categories_all"
                                   name="permission[clients_all][categories_all]" data-checkem-parent="permission[clients_all]"
                                {{ (json_decode($user->permission) && in_array('categories_all', json_decode($user->permission, true)['clients_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="categories_all">Client Category All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_manage" id="category_manage"
                                           name="permission[clients_all][categories_all][category_manage]" data-checkem-parent="permission[clients_all][categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_manage', json_decode($user->permission, true)['clients_all']['categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_manage"> Manage Category</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_detail" id="category_detail"
                                           name="permission[clients_all][categories_all][category_detail]" data-checkem-parent="permission[clients_all][categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_detail', json_decode($user->permission, true)['clients_all']['categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_detail">Category Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_create" id="category_create"
                                           name="permission[clients_all][categories_all][category_create]" data-checkem-parent="permission[clients_all][categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_create', json_decode($user->permission, true)['clients_all']['categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_create">Category Create</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_edit" id="category_edit"
                                           name="permission[clients_all][categories_all][category_edit]" data-checkem-parent="permission[clients_all][categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_edit', json_decode($user->permission, true)['clients_all']['categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_edit">Category edit</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_status" id="category_status"
                                           name="permission[clients_all][categories_all][category_status]" data-checkem-parent="permission[clients_all][categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_status', json_decode($user->permission, true)['clients_all']['categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_status">Category Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="category_delete" id="category_delete"
                                           name="permission[clients_all][categories_all][category_delete]" data-checkem-parent="permission[clients_all][categories_all]"
                                        {{ (json_decode($user->permission) && in_array('category_delete', json_decode($user->permission, true)['clients_all']['categories_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="category_delete">Category Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</div>
