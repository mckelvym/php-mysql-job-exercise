/**
 * 
 * @author mark mckelvy
 *
 */


function reset_inputs (thisform)
{
	// reset inputs
	// http://webcheatsheet.com/javascript/form_validation.php
	for each (elem in thisform.elements)
	{
		if (elem.type == "text" || elem.type == "select-one" || elem.type == "select-multiple")
		{
			elem.style.background = '';
		}
	}
}

function validate_required (field)
{
	// http://www.w3schools.com/jS/js_form_validation.asp
	// http://webcheatsheet.com/javascript/form_validation.php
	with (field)
	{
		if (value == null || value == "")
		{
			field.style.background = 'Red';
			return false;
		}
		else
		{
			return true;
		}
	}
}

function field_set (fieldvar, field)
{
	if (fieldvar == null)
		return field;
	else
		return fieldvar;
}

function append_with_newline (orig, append_text)
{
	if (orig != null)
		return orig + '\n' + append_text;
	return append_text;
}

function validate_form (thisform)
{
	var field_of_focus;
	var alert_message;

	reset_inputs (thisform);

	with (thisform)
	{
		if (validate_required (firstname_) == false)
		{
			field_of_focus = field_set (field_of_focus, firstname_);
			alert_message = append_with_newline (alert_message, "Firstname required.");
		}
		if (validate_required (lastname_) == false)
		{
			field_of_focus = field_set (field_of_focus, lastname_);
			alert_message = append_with_newline (alert_message, "Lastname required.");
		}
		if (validate_required (nickname_) == false)
		{
			field_of_focus = field_set (field_of_focus, nickname_);
			alert_message = append_with_newline (alert_message, "Nickname required.");
		}
		if (validate_required (document.getElementsByName("favorite_colors_[]")[0]) == false)
		{
			field_of_focus = field_set (field_of_focus, document.getElementsByName("favorite_colors_[]")[0]);
			alert_message = append_with_newline (alert_message, "At least one favorite color required.");
		}
		if (validate_required (degree_) == false)
		{
			field_of_focus = field_set (field_of_focus, degree_);
			alert_message = append_with_newline (alert_message, "Degree required.");
		}
		
		if (alert_message != null)
		{
			alert (alert_message);
			field_of_focus.focus();
			return false;
		}
	}
}
