<template>
    <div class="main">
  <div class="imgSection">
    <div class="imgWrapper">
          <img src="http://www.purplebase.co.uk/media/catalog/product/cache/1/image/9df78eab33525d08d6e5fb8d27136e95/s/k/skullcandy-mix-master-1.png" alt="headphones type 1" class = "headphone h1">
      <img src="https://staticshop.o2.co.uk/product/images/skullcandy_uprock_spaced_black_header.png?cb=7bf28ff7a5a128112ffae51d084b9f8e" alt="headphones type 2" class = "headphone h2">
      <img src="http://zenoshop.com/1182-thickbox_default/skullcandy-crusher-over-ear-headphones-white.jpg" alt="headphones type 2" class = "headphone h3" >
      
    </div>
    <img src="https://www.myvoicecomm.com/images/brand_logos-nav/logo-Skullcandy.png" alt="logo" class ="logo">
  </div>
  <div class="infoSection">
    <div class="product1 product hide">
      <div class="productName">CRUSHER Wireless</div>
      <div class="productNo">512s</div>
      <div class="price">$200.00</div>
      <div class="productColor">FIND YOUR COLOR</div>
      <div class="colors">
        <div class="c1"></div>
        <div class="c2"></div>
        <div class="c3"></div>
      </div>
      <div class="line"></div>
      <div class="rate">4.1 / 5</div>
      <div class="productRate">Rate</div>
      <div class="addToCart">ADD TO CART</div>
      <div class="addToWishlist">
        <div class="heart">&hearts;</div>
        ADD TO WISHLIST
      </div>
    </div>
    <div class="product2 show product">
      <div class="productName">Hesh-2 Wireless</div>
      <div class="productNo">71r1</div>
      <div class="price">$179.99</div>
      <div class="productColor">FIND YOUR COLOR</div>
      <div class="colors">
        <div class="c1"></div>
        <div class="c2"></div>
        <div class="c3"></div>
      </div>
      <div class="line"></div>
      <div class="rate">4.7 / 5</div>
      <div class="productRate">Rate</div>
      <div class="addToCart">ADD TO CART</div>
      <div class="addToWishlist">
        <div class="heart">&hearts;</div>
        ADD TO WISHLIST
      </div>
    </div>
    <div class="product3 product hide">
      <div class="productName">WHITE POWER</div>
      <div class="productNo">wI20</div>
      <div class="price">$230.00</div>
      <div class="productColor">FIND YOUR COLOR</div>
      <div class="colors">
        <div class="c1"></div>
        <div class="c2"></div>
        <div class="c3"></div>
      </div>
      <div class="line"></div>
      <div class="rate">5 / 5</div>
      <div class="productRate">Rate</div>
      <div class="addToCart">ADD TO CART</div>
      <div class="addToWishlist">
        <div class="heart">&hearts;</div>
        ADD TO WISHLIST
      </div>
    </div>
  </div>
  <div class="next">&#8594;</div>
  <div class="pre">&#8592;</div>
</div>
</template>
<script setup>
let counter = 2;
const main = document.querySelector('.main');
const products = document.querySelectorAll('.product');
const imgWrapper = document.querySelector('.imgWrapper');

function moveImgs(){
  switch(counter){
    case 1:
      imgWrapper.style.top = "80%";
      break;
    case 2: 
      imgWrapper.style.top = "0";
      break;
    case 3:
      imgWrapper.style.top = "-80%";
      break;
  }
}

function nextProduct(){
  const index = counter-1;
  moveImgs();
  products[index-1].classList.remove('show');
  products[index-1].classList.add('hide');
  products[index].classList.remove('hide');
  products[index].classList.add('show');
}
function prevProduct(){
  const index = counter-1;
  moveImgs();
  products[index+1].classList.remove('show');
  products[index+1].classList.add('hide');
  products[index].classList.remove('hide');
  products[index].classList.add('show');
 
}


main.addEventListener('click', function(e){
  if(e.target.className.indexOf("pre") > -1 && counter > 1){
    counter--;
    prevProduct();
    return;
  };
  if(e.target.className.indexOf("next") > -1 && counter < 3){
    counter++;
    nextProduct();
    return;
  };
  
})
</script>
<style scoped>
body{
  margin: 0;
  padding: 0;
  background: whitesmoke;
}
.main{
  display:flex;
  position: absolute;
  top:50%;
  left:50%;
  transform: translate(-50%, -50%);
}
.imgSection{
  height: 350px;
  width: 300px;
  background-color: #CB3843;
  position: relative;
  border-radius: 15px;
  overflow: hidden;
}
.imgWrapper{
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  transition: top 0.5s;
}
.infoSection{
  height: 300px;
  width: 450px;
  background-color: #0d1F2D;
  position: relative;
  margin-top: 25px;
  margin-left: -150px;
  border-radius: 15px;
  box-shadow: 10px 10px 10px rgba(0,0,0,.2);
}
.product2{
  height: 300px;
  width: 300px;
  position: absolute;
  left: 33%;
}
.headphone{
  width: 50%;
  position: absolute;
  top: 50%;
  left:50%;
  transform: translate(-50%, -50%);
  z-index: 99;
}
.logo{
  width: 130%;
  position: absolute;
  top: 29%;
  left: -40%;
  transform: rotate(-90deg);
  opacity: 0.1;
}
.productName{
  font-family: fantasy;
  font-size: 25px;
  color: white;
  margin-top: 40px;
  margin-left: 5px;
}
.productNo{
  font-family: arial;
  font-size: 13px;
  color: white;
  margin-top: 5px;
  margin-left: 5px;
  
}
.price{
  font-family: arial;
  font-size: 40px;
  color: white;
  margin-top: 10px;
  margin-left: 5px;
  
}
.productColor{
  font-family: arial;
  font-size: 10px;
  color: white;
  font-weight: bold;
  margin-top: 40px;
  margin-left: 20px;
}
.colors{
  margin-top: 15px;
  margin-left: 35px;
  display: flex;
  
}
.c1, .c2, .c3{
  height: 15px;
  width: 15px;
  background-color: #c5c5c5;
  border-radius: 50%;
}
.c1{
  box-shadow: 0 0 0 2px #0D1F2D, 0 0 0 3.5px #CB3843;
}
.c2{
  background-color: #6C4B3F;
  margin-left: 10px;
}
.c3{
  background-color: #daaf84;
  margin-left: 10px;
}
.rate{
  height: 60px;
  width: 60px;
  font-family: arial;
  font-size: 12px;
  color: white;;
  font-weight: bold;
  text-align: center;
  line-height: 60px;
  border-radius: 50%;
  border: 2px solid #CB3843;
  position: absolute;
  top: 60%;
  left: 68%;
  transform: translate(-50%, -50%);
}
.productRate{
  font-family: arial;
  font-size: 10px;
  color: white;
  font-weight: bold;
  position: absolute;
  top: 75%;
  left: 68%;
  transform: translate(-50%, -50%);
  
}
.line{
  height: 100px;
  width: 2px;
  position: absolute;
  background-color: #CB3843;
  top: 63%;
  left: 48%;
  transform: translate(-50%, -50%);
  
}
.addToCart{
  height: 35px;
  width: 100px;
  background-color: #cb3843;
  border-radius: 25px;
  font-family: arial;
  color: white;
  font-size: 11px;
  font-weight: bold;
  text-align: center;
  line-height: 35px;
  position: absolute;
  top: 88%;
  left: 25%;
  transform: translate(-50%, -50%);
  cursor: pointer;
}
.addToWishlist{
  width: 150px;
  display: flex;
  font-family: arial;
  color: white;
  font-weight: bold;
  font-size: 10px;
  position: absolute;
  top: 88%;
  left: 79%;
  transform: translate(-50%, -50%);
  cursor: pointer;
}
.heart{
  line-height: 15px;
  font-size: 15px;
  color: #cb3843;
  margin-right: 5px;
  
}
.next, .pre{
  height: 50px;
  width: 50px;
  background-color: #fff;
  border-radius: 50%;
  font-family: monospace;
  font-size: 25px;
  font-weight: bold;
  text-align: center;
  line-height: 45px;
  color: #cb3843;
  position: absolute;
  left: 100%;
  top: 50%;
  transform: translate(-50%, -50%);
  box-shadow: 5px 5px 10px rgba(0,0,0,.2);
  cursor: pointer;
}
.pre{
  left: 0%;
  box-shadow: 5px 5px 10px rgba(0,0,0,.2);
}
.h1{
  top: -30%;
}
.h3{
  top: 130%;
}
.product1, .product3{
  height: 300px;
  width: 300px;
  position: absolute;
  left: 33%;
}
.show{
  opacity: 1;
  z-index: 100;
  transition: opacity .5s;
}
.hide{
  opacity: 0;
  transition: opacity .5s;
}

</style>