# # FieldOptionsRequestSchema

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**fields** | **string[]** | List of field names to get options for |
**dependent_fields** | **array<string,\BhrSdk\Model\FieldOptionsRequestSchemaDependentFieldsValueInner[]>** | Dependent fields and their values that affect the options of the requested fields | [optional]
**filters** | **object** | Optional filters to apply when retrieving field options. Filters limit the returned options based on other field values. The object contains a &#x60;match&#x60; key (&#x60;all&#x60; or &#x60;any&#x60;) and a &#x60;filters&#x60; array of objects with &#x60;field&#x60;, &#x60;operator&#x60;, and &#x60;value&#x60; keys. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
