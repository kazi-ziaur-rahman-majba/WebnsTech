<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#queries" aria-expanded="true" aria-controls="queries">
            <label class="form-check-label" for="queries">
                Queries
            </label>
        </button>
    </h2>
    <div id="queries" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
        <div class="accordion-body">

            <div class="row ms-1">
                <div class="form-check col-md-12">
                    <input class="form-check-input" type="checkbox" id="query_all" value="query_all" name="permission[query_all]" />
                    <label class="form-check-label" for="query_all">Queries All</label>
                </div>
            </div>

            <div class="row mx-1">
                <ul>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="subscriptions_all" value="subscriptions_all"
                                   name="permission[query_all][subscriptions_all]" data-checkem-parent="permission[query_all]"
                                {{ (json_decode($user->permission) && in_array('subscriptions_all', json_decode($user->permission, true)['query_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="subscriptions_all">Subscriptions All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="subscription_manage" id="subscription_manage"
                                           name="permission[query_all][subscriptions_all][subscription_manage]" data-checkem-parent="permission[query_all][subscriptions_all]"
                                        {{ (json_decode($user->permission) && in_array('subscription_manage', json_decode($user->permission, true)['query_all']['subscriptions_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="subscription_manage"> Manage Subscriptions</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="subscription_delete" id="subscription_delete"
                                           name="permission[query_all][subscriptions_all][subscription_delete]" data-checkem-parent="permission[query_all][subscriptions_all]"
                                        {{ (json_decode($user->permission) && in_array('subscription_delete', json_decode($user->permission, true)['query_all']['subscriptions_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="subscription_delete">Subscription Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="contact_massage_all" value="contact_massage_all"
                                   name="permission[query_all][contact_massage_all]" data-checkem-parent="permission[query_all]"
                                {{ (json_decode($user->permission) && in_array('contact_massage_all', json_decode($user->permission, true)['query_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="contact_massage_all">Contact Massages All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="contact_massage_manage" id="contact_massage_manage"
                                           name="permission[query_all][contact_massage_all][contact_massage_manage]" data-checkem-parent="permission[query_all][contact_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('contact_massage_manage', json_decode($user->permission, true)['query_all']['contact_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="contact_massage_manage">Manage Contact Massages</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="contact_massage_detail" id="contact_massage_detail"
                                           name="permission[query_all][contact_massage_all][contact_massage_detail]" data-checkem-parent="permission[query_all][contact_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('contact_massage_detail', json_decode($user->permission, true)['query_all']['contact_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="contact_massage_detail">Contact Massages Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="contact_massage_note" id="contact_massage_note"
                                           name="permission[query_all][contact_massage_all][contact_massage_note]" data-checkem-parent="permission[query_all][contact_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('contact_massage_note', json_decode($user->permission, true)['query_all']['contact_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="contact_massage_note">Contact Massages Note</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="contact_massage_status" id="contact_massage_status"
                                           name="permission[query_all][contact_massage_all][contact_massage_status]" data-checkem-parent="permission[query_all][contact_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('contact_massage_status', json_decode($user->permission, true)['query_all']['contact_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="contact_massage_status">Contact Massages Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="contact_massage_delete" id="contact_massage_delete"
                                           name="permission[query_all][contact_massage_all][contact_massage_delete]" data-checkem-parent="permission[query_all][contact_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('contact_massage_delete', json_decode($user->permission, true)['query_all']['contact_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="contact_massage_delete">Contact Massages Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="demo_request_all" value="demo_request_all"
                                   name="permission[query_all][demo_request_all]" data-checkem-parent="permission[query_all]"
                                {{ (json_decode($user->permission) && in_array('demo_request_all', json_decode($user->permission, true)['query_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="demo_request_all">Demo Request All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="demo_request_manage" id="demo_request_manage"
                                           name="permission[query_all][demo_request_all][demo_request_manage]" data-checkem-parent="permission[query_all][demo_request_all]"
                                        {{ (json_decode($user->permission) && in_array('demo_request_manage', json_decode($user->permission, true)['query_all']['demo_request_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="demo_request_manage">Manage Demo Request</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="demo_request_detail" id="demo_request_detail"
                                           name="permission[query_all][demo_request_all][demo_request_detail]" data-checkem-parent="permission[query_all][demo_request_all]"
                                        {{ (json_decode($user->permission) && in_array('demo_request_detail', json_decode($user->permission, true)['query_all']['demo_request_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="demo_request_detail">Demo Request Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="demo_request_note" id="demo_request_note"
                                           name="permission[query_all][demo_request_all][demo_request_note]" data-checkem-parent="permission[query_all][demo_request_all]"
                                        {{ (json_decode($user->permission) && in_array('demo_request_note', json_decode($user->permission, true)['query_all']['demo_request_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="demo_request_note">Demo Request Note</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="demo_request_status" id="demo_request_status"
                                           name="permission[query_all][demo_request_all][demo_request_status]" data-checkem-parent="permission[query_all][demo_request_all]"
                                        {{ (json_decode($user->permission) && in_array('demo_request_status', json_decode($user->permission, true)['query_all']['demo_request_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="demo_request_status">Demo Request Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="demo_request_delete" id="demo_request_delete"
                                           name="permission[query_all][demo_request_all][demo_request_delete]" data-checkem-parent="permission[query_all][demo_request_all]"
                                        {{ (json_decode($user->permission) && in_array('demo_request_delete', json_decode($user->permission, true)['query_all']['demo_request_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="demo_request_delete">Demo Request Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="support_massage_all" value="support_massage_all"
                                   name="permission[query_all][support_massage_all]" data-checkem-parent="permission[query_all]"
                                {{ (json_decode($user->permission) && in_array('support_massage_all', json_decode($user->permission, true)['query_all'] ?? [])) ? 'checked' : '' }} />
                            <label class="form-check-label" for="support_massage_all">Support Massages All</label>
                        </div>
                        <ul class="row d-flex col-12">
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="support_massage_manage" id="support_massage_manage"
                                           name="permission[query_all][support_massage_all][support_massage_manage]" data-checkem-parent="permission[query_all][support_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('support_massage_manage', json_decode($user->permission, true)['query_all']['support_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="support_massage_manage">Manage Support Massages</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="support_massage_detail" id="support_massage_detail"
                                           name="permission[query_all][support_massage_all][support_massage_detail]" data-checkem-parent="permission[query_all][support_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('support_massage_detail', json_decode($user->permission, true)['query_all']['support_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="support_massage_detail">Support Massages Detail</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="support_massage_note" id="support_massage_note"
                                           name="permission[query_all][support_massage_all][support_massage_note]" data-checkem-parent="permission[query_all][support_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('support_massage_note', json_decode($user->permission, true)['query_all']['support_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="support_massage_note">Support Massages Note</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="support_massage_status" id="support_massage_status"
                                           name="permission[query_all][support_massage_all][support_massage_status]" data-checkem-parent="permission[query_all][support_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('support_massage_status', json_decode($user->permission, true)['query_all']['support_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="support_massage_status">Support Massages Status</label>
                                </div>
                            </li>
                            <li class="col-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="support_massage_delete" id="support_massage_delete"
                                           name="permission[query_all][support_massage_all][support_massage_delete]" data-checkem-parent="permission[query_all][support_massage_all]"
                                        {{ (json_decode($user->permission) && in_array('support_massage_delete', json_decode($user->permission, true)['query_all']['support_massage_all'] ?? [])) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="support_massage_delete">Support Massages Delete</label>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</div>



