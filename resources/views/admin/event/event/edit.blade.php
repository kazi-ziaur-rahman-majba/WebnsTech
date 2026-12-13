@extends('admin.master')

@section('title')
    Edit Event
@endsection

@section('content')

    <section class="py-5">

        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">
                <a href="{{ route('event.index') }}">Event</a>
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Event</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        {{--        message--}}
        <p class="text-center text-primary">{{session('message')}}</p>

        <hr>
        <!-- Create Category Form-->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card">
                    <div class="card-header py-3 bg-transparent">
                        <h5 class="mb-0">Edit Event</h5>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 ">
                            <form class="row g-3" method="post" action="{{route('event.update', Crypt::encryptString($event->id) )}}" enctype="multipart/form-data">
                                @csrf
                                @method('patch')

                                <div class="col-12 form-group">
                                    <label for="event_category_id" class="form-label"> Event Category </label>
                                    <select class="form-control select2 form-select" name="event_category_id" id="event_category_id" >
                                        <option value="" selected > Select Event Category </option>
                                        @foreach($event_categories as $category)
                                            <option value="{{ $category->id }}" {{$category->id == $event->event_category_id ? 'selected' : ''}}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="date_time" class="form-label"> Event Date & Time </label>
                                    <input class="form-control" type="datetime-local" name="date_time" id="date_time" placeholder="Enter event date time" value="{{ $event->date_time }}" required />
                                </div>

                                <div class="col-12">
                                    <label for="location" class="form-label"> Event Location </label>
                                    <input class="form-control" type="text" name="location" id="location" placeholder="Enter event location" value="{{ $event->location }}" required />
                                </div>

                                <div class="col-12">
                                    <label for="tag" class="form-label"> Event Tag </label>
                                    <input class="form-control" type="text" name="tag" id="tag-input1" placeholder="Enter event tag" value="{{unserialize($event->tag)}}" required />
                                </div>

                                <div class="col-12">
                                    <label for="title" class="form-label"> Event Title </label>
                                    <input class="form-control" type="text" name="title" id="title" placeholder="Enter event title" value="{{ $event->title }}" required />
                                </div>

                                <div class="col-12">
                                    <label for="image" class="form-label"> Event Feature Image </label>
                                    <input class="form-control" type="file" name="image" id="image" placeholder="Enter event image" value="{{ $event->image }}"  />
                                    <img class="img-fluid my-2" src="{{ asset($event->image) }}" alt="{{ $event->alt }}" style="height: 100px;" />
                                </div>

                                <div class="col-12">
                                    <label for="alt" class="form-label"> Event Feature Image Alt</label>
                                    <input class="form-control" type="text" name="alt" id="alt" placeholder="Enter event image alt" value="{{ $event->alt }}" required />
                                </div>

                                <div class="col-12 form-group">
                                    <label for="event_status" class="form-label"> Event Status</label>
                                    <select class="form-control select2 form-select" name="event_status" id="event_status" required>
                                        <option value="{{ $event->event_status }}">{{ $event->event_status }}</option>
                                        <option value="Up coming">Up coming</option>
                                        <option value="On-going">On-going</option>
                                        <option value="Finished">Finished</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="short_description" class="form-label"> Event short Description</label>
                                    <textarea class="form-control summernote" name="short_description" id="editor" cols="30" rows="5">{{ $event->short_description }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label"> Event Description</label>
                                    <textarea class="form-control summernote" name="description" id="editor1" cols="30" rows="10">{{ $event->description }}</textarea>
                                </div>

                                <div class="col-12 text-center">
                                    <button class="btn all-btn-same px-4" type="submit">Update</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>


    <style>
        .tags-input-wrapper{
            background: transparent;
            padding: 5px;
            border-radius: 4px;
            /*max-width: 400px;*/
            border: 1px solid #ccc
        }
        .tags-input-wrapper input{
            border: none;
            background: transparent;
            outline: none;
            /*width: 140px;*/
            margin-left: 8px;
        }
        .tags-input-wrapper .tag{
            display: inline-block;
            background-color: #f8c243;
            color: white;
            border-radius: 40px;
            padding: 0px 3px 0px 7px;
            margin-right: 5px;
            margin-bottom: 3px;
            box-shadow: 0 5px 15px -2px rgba(0, 0, 0, 0.43)
        }
        .tags-input-wrapper .tag a {
            margin: 0 7px 3px;
            display: inline-block;
            cursor: pointer;
        }
    </style>

    <script>

        (function(){

            "use strict"


            // Plugin Constructor
            var TagsInput = function(opts){
                this.options = Object.assign(TagsInput.defaults , opts);
                this.init();
            }

            // Initialize the plugin
            TagsInput.prototype.init = function(opts){
                this.options = opts ? Object.assign(this.options, opts) : this.options;

                if(this.initialized)
                    this.destroy();

                if(!(this.orignal_input = document.getElementById(this.options.selector)) ){
                    console.error("tags-input couldn't find an element with the specified ID");
                    return this;
                }

                this.arr = [];
                this.wrapper = document.createElement('div');
                this.input = document.createElement('input');
                init(this);
                initEvents(this);

                this.initialized =  true;
                return this;
            }

            // Add Tags
            TagsInput.prototype.addTag = function(string){

                if(this.anyErrors(string))
                    return ;

                this.arr.push(string);
                var tagInput = this;

                var tag = document.createElement('span');
                tag.className = this.options.tagClass;
                tag.innerText = string;

                var closeIcon = document.createElement('a');
                closeIcon.innerHTML = '&times;';

                // delete the tag when icon is clicked
                closeIcon.addEventListener('click' , function(e){
                    e.preventDefault();
                    var tag = this.parentNode;

                    for(var i =0 ;i < tagInput.wrapper.childNodes.length ; i++){
                        if(tagInput.wrapper.childNodes[i] == tag)
                            tagInput.deleteTag(tag , i);
                    }
                })


                tag.appendChild(closeIcon);
                this.wrapper.insertBefore(tag , this.input);
                this.orignal_input.value = this.arr.join(',');

                return this;
            }

            // Delete Tags
            TagsInput.prototype.deleteTag = function(tag , i){
                tag.remove();
                this.arr.splice( i , 1);
                this.orignal_input.value =  this.arr.join(',');
                return this;
            }

            // Make sure input string have no error with the plugin
            TagsInput.prototype.anyErrors = function(string){
                if( this.options.max != null && this.arr.length >= this.options.max ){
                    console.log('max tags limit reached');
                    return true;
                }

                if(!this.options.duplicate && this.arr.indexOf(string) != -1 ){
                    console.log('duplicate found " '+string+' " ')
                    return true;
                }

                return false;
             }

            // Add tags programmatically
            TagsInput.prototype.addData = function(array){
                var plugin = this;

                array.forEach(function(string){
                    plugin.addTag(string);
                })
                return this;
            }

            // Get the Input String
            TagsInput.prototype.getInputString = function(){
                return this.arr.join(',');
            }


            // destroy the plugin
            TagsInput.prototype.destroy = function(){
                this.orignal_input.removeAttribute('hidden');

                delete this.orignal_input;
                var self = this;

                Object.keys(this).forEach(function(key){
                    if(self[key] instanceof HTMLElement)
                        self[key].remove();

                    if(key != 'options')
                        delete self[key];
                });

                this.initialized = false;
            }

            // Private function to initialize the tag input plugin
            function init(tags){
                // tags.wrapper.append(tags.input);
                // tags.wrapper.classList.add(tags.options.wrapperClass);
                // tags.orignal_input.setAttribute('hidden' , 'true');
                tags.orignal_input.parentNode.insertBefore(tags.wrapper , tags.orignal_input);
            }

{{--            // initialize the Events--}}
            function initEvents(tags){
                tags.wrapper.addEventListener('click' ,function(){
                    tags.input.focus();
                });


                tags.input.addEventListener('keydown' , function(e){
                    var str = tags.input.value.trim();

                    if( !!(~[9 , 13 , 188].indexOf( e.keyCode ))  )
                    {
                        e.preventDefault();
                        tags.input.value = "";
                        if(str != "")
                            tags.addTag(str);
                    }

                });
            }


            // Set All the Default Values
            TagsInput.defaults = {
                selector : '',
                wrapperClass : 'tags-input-wrapper',
                tagClass : 'tag',
                max : null,
                duplicate: false
            }

            window.TagsInput = TagsInput;

        })();

        var tagInput1 = new TagsInput({
            selector: 'tag-input1',
            duplicate : false,
            max : 10
        });


    </script>

@endsection
