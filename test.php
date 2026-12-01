<html>
<head>
  <title>Internal JS</title>
  <script src="js/test.js"></script>
</head>
<body>
  <h2>My First Page</h2>
  <script>
    document.write("Welcome to JavaScript!");
  </script>
  
  <button onclick="alert('Hello!')">Click Me</button>

  <script>console.log("Hi");</script>

  <p id="x">Hello, World!</p>

  

  <script>
    // var example
var x = 10;
var x = 20;   // Re-declaration allowed
x = 30;       // Update allowed
console.log(x); // Output: 30


// let example
let y = 10;
// let y = 20; // Re-declaration NOT allowed
y = 25;       // Update allowed
console.log(y); // Output: 25


// const example
const z = 10;
// z = 20;     // Re-assignment NOT allowed
console.log(z); // Output: 10


// Block scope demonstration
if (true) {
  var a = 1;
  let b = 2;
  const c = 3;
}

console.log(a); // Works (var is function/global scoped)
// console.log(b); //  Error (let is block scoped)
// console.log(c); //  Error (const is block scoped)
  </script>
  
</body>
</html>
<script>
// Function without parameters 
function greet() {
  alert("Good Morning, BCA Class!");
}
greet(); // call
</script>
<!-- Function with parameters  -->
<script>
  function welcome(name) {
  document.write("Welcome, " + name + "<br>");
}

welcome("Aman");
welcome("Simran");
</script>

<!-- Function with return value  -->
<script>
  function add(a, b) {
  return a + b;
}

let sum = add(10, 20);
document.write("Sum = " + sum); // Sum = 30

</script>

<br>
<!-- Check even or odd  -->
<script>
  function checkEvenOdd(num) {
  if (num % 2 === 0) {
    return num + " is Even";
  } else {
    return num + " is Odd";
  }
}

document.write(checkEvenOdd(7)); // 7 is Odd

</script>