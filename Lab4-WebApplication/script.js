document.getElementById("colorPicker").oninput = function() {
  document.getElementById("sample").style.color = this.value;
};

document.getElementById("widthSlider").oninput = function() {
  document.getElementById("sample").style.width = this.value + "px";
};
