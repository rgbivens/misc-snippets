// Get the field's value
var val = event.value;

// Allow the field to be empty
if (val === "") {
	event.rc = true;
} else {
	var num = Number(val);

	// Check it's a valid number
	if (isNaN(num)) {
		app.alert("Please enter a valid number.");
		event.rc = false;
	}
	
	// Check it's an integer (evenness only makes sense for whole numbers)
	else if (!Number.isInteger(num)) {
		app.alert("Please enter a whole number.");
		event.rc = false;
	}
	
	// Check it's not negative
	else if (num < 0) {
		app.alert("Please enter a non-negative number.");
		event.rc = false;
	}
	
	// Check it's even
	else if (num % 2 !== 0) {
		app.alert("Please enter an even number.");
		event.rc = false;
	}
	
	// If it passes all the checks, accept the value
	else {
		event.rc = true;
	}
}