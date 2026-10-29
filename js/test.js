

// if/else 
    let marks = 72;

if (marks >= 90) {
    console.log("Grade A");
} else if (marks >= 60) {
    console.log("Grade B");
} else {
    console.log("Grade C");
}

// switch case 
let day = 3;

switch (day) {
  case 1: console.log("Monday"); break;
  case 2: console.log("Tuesday"); break;
  case 3: console.log("Wednesday"); break;
  default: console.log("Other day");
}

// for loop

// Print table of 5
for (let i = 1; i <= 10; i++) {
  console.log("5 x " + i + " = " + (5 * i));
}

// while loop 
let i = 1;
while (i <= 5) {
  console.log(i + " ");
  i++;
}

// do while loop

let n = 1;
do {
  console.log(n + " ");
  n++;
} while (n <= 5);

// break and continue 

for (let i = 1; i <= 10; i++) {
  if (i == 5) continue; // skip 5
  if (i == 8) break;    // stop at 8
  console.log(i + " ");
}
// Output: 1 2 3 4 6 7
