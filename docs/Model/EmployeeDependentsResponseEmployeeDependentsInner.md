# # EmployeeDependentsResponseEmployeeDependentsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The unique ID of the dependent record. | [optional]
**employee_id** | **string** | The internal employee ID of the employee this dependent belongs to. | [optional]
**first_name** | **string** | The dependent&#39;s first name. | [optional]
**middle_name** | **string** | The dependent&#39;s middle name. Null if not set. | [optional]
**last_name** | **string** | The dependent&#39;s last name. | [optional]
**relationship** | **string** | The dependent&#39;s relationship to the employee. | [optional]
**gender** | **string** | The dependent&#39;s gender. | [optional]
**masked_ssn** | **string** | The dependent&#39;s masked SSN (e.g. \&quot;xxx-xx-1234\&quot;). Null if no SSN on file. | [optional]
**masked_sin** | **string** | The dependent&#39;s masked SIN. Null if no SIN on file. | [optional]
**date_of_birth** | **\DateTime** | The dependent&#39;s date of birth in YYYY-MM-DD format. | [optional]
**address_line1** | **string** | The first line of the dependent&#39;s address. Null if not set. | [optional]
**address_line2** | **string** | The second line of the dependent&#39;s address. Null if not set. | [optional]
**city** | **string** | The dependent&#39;s city. Null if not set. | [optional]
**state** | **string** | The dependent&#39;s state as a full name (e.g. \&quot;Utah\&quot;). Null if not set. | [optional]
**zip_code** | **string** | The dependent&#39;s ZIP or postal code. Null if not set. | [optional]
**home_phone** | **string** | The dependent&#39;s home phone number. Null if not set. | [optional]
**country** | **string** | The dependent&#39;s country as a full name (e.g. \&quot;United States\&quot;). Null if not set. | [optional]
**is_us_citizen** | **string** | Whether the dependent is a US citizen. \&quot;yes\&quot; or \&quot;no\&quot;. Null if not set. | [optional]
**is_student** | **string** | Whether the dependent is currently a student. \&quot;yes\&quot; or \&quot;no\&quot;. Null if not set. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
