
let buttons= document.querySelectorAll('.delete-cart');
let deleteProductsFromCartBar= document.querySelectorAll('.delete-product-cart-leftBar');
let deleteProductsFromCart= document.querySelectorAll('.delete-product-cart');
let productLinks= document.querySelector('.product-cart-delete');

//console.log(cart.querySelector('button'))
// a.onclick = function (e){
//     e.preventDefault()
//     let token = document.querySelector('input[name=_token]').value;
//     console.log(token);
//
// }

deleteProductsFromCart.forEach((button) => {

    button.querySelector('a').onclick = function (e){

        e.preventDefault();

        let productId = button.querySelector('.cart-product').value;

        $.ajax({
            url:'https://' + window.location.host + `/cart/removeProduct/${productId}` ,
            type:"POST",
            data: {},
            // beforeSend: function(){
            //     console.log( this.data );
            // },
            success:function(data){

                location.reload();
            },
            error: function (data) {
                var errors = $.parseJSON(data.responseText);
                console.log(errors)
            }
        });

    }

})


deleteProductsFromCartBar.forEach((button) => {

    button.querySelector('button').onclick = function (e){

        let productId = button.querySelector('.cart-product').value;

        $.ajax({
            url: 'https://' + window.location.host + `/cart/removeProduct/${productId}` ,
            type:"POST",
            data: {},
            // beforeSend: function(){
            //     console.log( this.data );
            // },
            success:function(data){

                location.reload();
            },
            error: function (data) {
                var errors = $.parseJSON(data.responseText);
                console.log(errors)
            }
        });

    }
})




