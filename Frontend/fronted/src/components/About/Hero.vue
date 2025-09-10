<template>
  <div class="wrapper">
    <img
      src="https://images.unsplash.com/photo-1588421874990-1fe162747f9b?q=80&w=1287&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
      alt="" />
    <div class="text">
      <h1>About Us</h1>
    </div>
  </div>
  <div class="aboutText">
    <h3>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Et beatae saepe laboriosam praesentium illo eligendi
      pariatur adipisci qui eveniet deleniti, dolore quis vitae consequatur quibusdam modi animi architecto
      necessitatibus optio. Lorem ipsum dolor sit amet consectetur adipisicing elit. Nam beatae quis necessitatibus
      tempore distinctio quam excepturi ipsa unde, fugiat enim? Distinctio eum quas praesentium numquam nostrum minima
      voluptatibus molestiae deserunt!</h3>
  </div>
</template>

<style scoped>
.wrapper {
  width: 92vw;
  height: 60vh;
  position: relative;
  border-radius: 0 0 5em 5em;
  overflow: hidden;
  margin: auto;
}

img {
  position: absolute;
  width: 100vw;
  height: 60vh;
  object-fit: cover;

  filter: blur(3px);
  z-index: -1;
}

.text {
  width: 100vw;
  height: 60vh;
  background: rgba(0, 0, 0, 0.3);
}

.text h1 {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  color: white;
  font-size: 3em;
  font-weight: 900;
  text-transform: uppercase;
}

.aboutText h3 {
  width: 100vw;
  padding: 0 4em;
  margin-top: 2em;
  line-height: 2em;
  font-size: 1.2em;
  text-align: justify;
}
</style>
