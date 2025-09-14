let navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   profile.classList.remove('active');
}

let profile = document.querySelector('.header .flex .profile');

document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   navbar.classList.remove('active');
}

window.onscroll = () =>{
   profile.classList.remove('active');
   navbar.classList.remove('active');
}
// Example: Add to Cart and Wishlist
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        alert('You have added this opportunity to your cart!');
    });
});

document.querySelectorAll('.add-to-wishlist').forEach(button => {
    button.addEventListener('click', function() {
        alert('This opportunity has been added to your wishlist!');
    });
});
