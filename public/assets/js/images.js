function isEmpty(arr){

    for(let i in arr){

        return false;

    }

    return true;

}

Element.prototype.sortable = (function (){

    let dragEl, nextEl;

    function _unDraggable(elements){

        if(elements && elements.length){

            for(let i = 0; i < elements.length; i++){

                if(!elements[i].hasAttribute('draggable')){

                    elements[i].draggable = false;

                    _unDraggable(elements[i].children);

                }

            }

        }

    }

    function _onDragStart(e){

        e.stopPropagation();

        this.tempTarget = null;

        dragEl = e.target;

        nextEl = dragEl.nextSibling;

        e.dataTransfer.dropEffect = 'move';

        this.addEventListener('dragover', _onDragOver, false);
        this.addEventListener('dragend', _onDragEnd, false);

    }

    function _onDragOver(e){

        e.preventDefault();
        e.stopPropagation();

        e.dataTransfer.dropEffect = 'move';

        let target;

        if(e.target !== this.tempTarget){

            this.tempTarget = e.target;

            target = e.target.closest('[draggable=true]');

        }

        if(target && target !== dragEl && target.parentElement === this){

            let rect = target.getBoundingClientRect();

            let next = (e.clientY - rect.top)/(rect.bottom - rect.top) > .5;

            this.insertBefore(dragEl, next && target.nextSibling || target);

        }

    }

    function _onDragEnd(e){

        e.preventDefault();

        this.removeEventListener('dragover', _onDragOver, false);
        this.removeEventListener('dragend', _onDragEnd, false);

        if(nextEl !== dragEl.nextSibling){

            this.onDragUpdate && this.onDragUpdate(dragEl);

        }

    }

    return function (options){

        options = options || {};

        this.onDragUpdate = options.stop || null;

        let excludedElements = options.excludedElements && options.excludedElements.split(/,*\s+/) || null;

        [...this.children].forEach(item => {

            let draggable = true;

            if(excludedElements){

                for(let i in excludedElements){

                    if(excludedElements.hasOwnProperty(i) && item.matches(excludedElements[i])){

                        draggable = false;

                        break;

                    }

                }

            }

            item.draggable = draggable;

            _unDraggable(item.children);

        });

        this.removeEventListener('dragstart', _onDragStart, false);

        this.addEventListener('dragstart', _onDragStart, false);

    }

})()

createFile()
function createFile(){

    let files = document.querySelectorAll('input[type=file]');

    let fileStore = [];

    if(files.length){

        files.forEach(item =>{

            item.onchange = function (){

                let multiple = false;

                let container

                let parentContainer

                if(this.hasAttribute('multiple')){

                    multiple = true

                    parentContainer = this.closest('.gallery_container')

                    if (!parentContainer) return false

                    container = parentContainer.querySelectorAll('.empty_container')

                    if(container.length < this.files.length){

                        for( let i = 0 ; i < this.files.length - container.length; i++) {

                            let el = document.createElement('div')

                            el.classList.add('vg-dotted-square', 'vg-center', 'empty_container');

                            parentContainer.append(el);

                        }

                        container = parentContainer.querySelectorAll('.empty_container')

                    }
                }

                let fileName = item.name

                let attributeName = fileName.replace(/[\[\]]]/g, '');

                for( let i in this.files){

                    if(this.files.hasOwnProperty(i)){

                        if(multiple){

                            console.log(fileStore[fileName]);

                            if(typeof fileStore[fileName] === 'undefined') fileStore[fileName] = [];

                            let elId = fileStore[fileName].push(this.files[i]) - 1;

                            container[i].setAttribute(`data-delete-Field-${attributeName}`, elId)

                            showImage(this.files[i], container[i], function (){

                                parentContainer.sortable({excludedElements: 'label .empty_container'});

                            });

                            deleteImage(elId, attributeName, container[i]);

                        }else{

                            container = this.closest('.img_container').querySelector('.card-img')

                            showImage(this.files[i], container);

                        }
                    }
                }
            }

            let area = item.closest('.img_wrapper')

            if(area){

                dragAndDrop(area, item);

            }

        })

        let form = document.querySelector('#main-form')

        if(form){

            form.onsubmit = function (e){

                createJsSortable(form);

                if(!isEmpty(fileStore)){

                    e.preventDefault();

                    let formData = new FormData(this)

                    for (let i in fileStore){

                        if(fileStore.hasOwnProperty(i)){

                            formData.delete(i)

                            let rowName = i.replace(/[\[\]]]/g, '');

                            fileStore[i].forEach((item,index) =>{

                                formData.append(`${rowName}[${index}]`, item)

                            })

                        }

                    }

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    for(let [name, value] of formData) {
                        console.log(`${name} = ${value}`);
                    }

                    $.ajax({
                        url:this.getAttribute('action'),
                        type:"POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success:function(data){

                            console.log(data)
                            location.reload();
                        },
                        error: function (data) {
                            var errors = $.parseJSON(data.responseText);
                            console.log(errors)
                        }
                    });

                }
            }
        }

        function deleteImage(elId, attributeName, container){

            container.addEventListener('click', function (){

                this.remove()

                delete fileStore[attributeName][elId]

            })
        }

        function showImage(item, container, callback){

            container.innerHTML = '';

            let reader = new FileReader();

            reader.readAsDataURL(item);

            reader.onload = e => {

                container.innerHTML = '<img class="img_item" src="">';

                container.querySelector('img').setAttribute('src', e.target.result);

                container.classList.remove('empty_container')

                callback && callback();

            }
        }

        function  dragAndDrop(area, input){

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach((eventName, index) => {

                area.addEventListener(eventName, e => {

                    e.preventDefault();

                    e.stopPropagation();

                    if(index < 2){

                        area.style.background = 'lightblue';

                    }else{

                        area.style.background = '#fff';

                        if(index === 3){

                            input.files = e.dataTransfer.files;

                            input.dispatchEvent(new Event('change'));

                        }
                    }
                });
            });
        }
    }
}


let galleries = document.querySelectorAll('.gallery_container');

if(galleries.length){

    galleries.forEach(item => {

        item.sortable({

            excludedElements: 'label .empty_container',
            stop: function (dragEl){

            }

        })

    });

}

function createJsSortable(form){

    if(form){

        let sortable = form.querySelectorAll('input[type=file][multiple]');

        if(sortable.length){

            sortable.forEach(item => {

                let container = item.closest('.gallery_container');

                let name = item.getAttribute('name');

                if(name && container){

                    name = name.replace(/\[\]/g, '');

                    let inputSorting = form.querySelector(`input[name="js-sorting[${name}]"]`);

                    if(!inputSorting){

                        inputSorting = document.createElement('input');

                        inputSorting.type = 'hidden';

                        inputSorting.name = `js-sorting[${name}]`;

                        form.append(inputSorting);

                    }

                    let res = [];

                    for(let i in container.children){

                        if(container.children.hasOwnProperty(i)){

                            if(!container.children[i].matches('label') && !container.children[i].matches('.empty_container')){

                                if(container.children[i].tagName === 'A'){

                                    res.push(container.children[i].querySelector('img').getAttribute('src'));

                                }else{

                                    res.push(container.children[i].getAttribute(`data-delete-Field-${name}`));

                                }

                            }

                        }

                    }

                    inputSorting.value = JSON.stringify(res);

                }

            })

        }

    }



}






