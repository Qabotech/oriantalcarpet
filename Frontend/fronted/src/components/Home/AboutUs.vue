<template>
    <div class="wrapper">
        <div class="text">
            <h1>we are Orintal Carptes</h1>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ullam ex aliquid veniam libero, tenetur illo, sunt architecto blanditiis recusandae optio aliquam nobis animi ad doloremque doloribus in culpa itaque ipsam!</p>
        </div>
        <div class="img">
            <img src="https://plus.unsplash.com/premium_photo-1712016875220-36bd6b0c6628?q=80&w=1288&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="">
        </div>
    </div>
</template>

<style scoped>
.wrapper{
display: flex;
align-items: center;
    padding:0 4em;
}
.wrapper > div{
    width: 50vw;
    height: 100vh;
    overflow: hidden;
    display: flex;

}
.text{
    flex-direction: column;

    align-items: flex-start;
    justify-content: center;
}
.img{
    justify-content: center;
    align-items: center;
}
.img img{
    height: 80%;
    width: 30vw;
    border-radius: 20em 20em 0 0;
-webkit-box-shadow: 20px -10px 0px 5px var(--accent-color), 40px -15px 0px 5px var(--primary-color); 
box-shadow: 20px -10px 0px 5px var(--accent-color), 40px -15px 0px 5px var(--primary-color);
}

    
h1{
    font-size: 5em;
    font-weight: bold;
    text-transform: uppercase;
    color:var(--primary-color);
}
</style>