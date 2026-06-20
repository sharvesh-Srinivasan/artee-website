import React from "react";

const Loader = () => {
  return (
    <div style={styles.loaderContainer}>
      <img
        src="https://cdn.pixabay.com/animation/2023/10/08/03/19/03-19-26-213_512.gif"
        alt="Loading..."
        style={styles.loaderImage}
      />
    </div>
  );
};

const styles = {
  loaderContainer: {
    position: "fixed",
    top: 0,
    left: 0,
    width: "100vw",
    height: "100vh",
    backgroundColor: "#fff", // or use 'rgba(255,255,255,0.9)' for transparency
    display: "flex",
    justifyContent: "center",
    alignItems: "center",
    zIndex: 9999,
  },
  loaderImage: {
    width: 100,
    height: 100,
  },
};

export default Loader;
