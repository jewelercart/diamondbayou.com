function getRangeSliderView(slider_getid, minvalue, maxvalue, startval, endval) {
	var nonLinearSlider = document.getElementById(slider_getid);

	noUiSlider.create(nonLinearSlider, {
		//connect: true,
		//behaviour: 'tap',
		start: [ startval, endval ],
		connect: true,
		range: {
			// Starting at 500, step the value by 500,
			// until 4000 is reached. From there, step by 1000.
			'min': [ startval ],
			'1': [ 1, 1 ],
			'max': [ endval ]
		}
	});
	
	var lowerValue = document.getElementById(minvalue),
	//lowerOffset = document.getElementById('lower-offset'),
	upperValue = document.getElementById(maxvalue),
	//upperOffset = document.getElementById('upper-offset'),
	handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;

	// Display the slider value and how far the handle moved
	// from the left edge of the slider.
	nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {
		if ( !handle ) {
			claritymin = Math.round( values[handle] );
			if(slider_getid == 'pricesv_slder') {
				lowerValue.value = claritymin;	
			}
			
			$.cookies.set(minvalue, claritymin);
		} else {
			claritymax = Math.round( values[handle] );
			if(slider_getid == 'pricesv_slder') {
				upperValue.value = claritymax;	
			}
			
			$.cookies.set(maxvalue, claritymax);
		}
		
		clarity_max = ( claritymax === undefined ? endval : claritymax );
                
                setsession(minvalue, claritymin);
                setsession(maxvalue, clarity_max);
                
		//couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
                setTimeout(slidersearchdiamondslist, 1000);
	});
}

///// display decimal values in input files like: carat, depth, table, etc
function getRangeDecimalValue(slider_getid, minvalue, maxvalue, startval, endval) {
	var nonLinearSlider = document.getElementById(slider_getid);

	noUiSlider.create(nonLinearSlider, {
		//connect: true,
		//behaviour: 'tap',
		start: [ startval, endval ],
		connect: true,
		range: {
			// Starting at 500, step the value by 500,
			// until 4000 is reached. From there, step by 1000.
			'min': [ startval ],
			'max': [ endval ]
		}
	});
	
	var lowerValue = document.getElementById(minvalue),
	//lowerOffset = document.getElementById('lower-offset'),
	upperValue = document.getElementById(maxvalue),
	//upperOffset = document.getElementById('upper-offset'),
	handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;

	// Display the slider value and how far the handle moved
	// from the left edge of the slider.
	nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {
		if ( !handle ) {
			claritymin = values[handle];
			lowerValue.value = claritymin;
			
			$.cookies.set(minvalue, claritymin);
		} else {
			claritymax = ( values[handle] === undefined ? maxvalue : values[handle] );
			upperValue.value = claritymax;
			
			$.cookies.set(maxvalue, claritymax);
		}
		clarity_max = ( claritymax === undefined ? endval : claritymax );
		//couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
                
                setsession(minvalue, claritymin);
                setsession(maxvalue, clarity_max);
                
                setTimeout(slidersearchdiamondslist, 1000);
	});
}