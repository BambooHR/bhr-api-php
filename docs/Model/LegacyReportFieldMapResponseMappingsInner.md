# # LegacyReportFieldMapResponseMappingsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**legacy_field_id** | **string** | Identifier the legacy report API emitted for this field: an api alias such as &#x60;location&#x60;, or &#x60;&lt;fieldId&gt;&#x60; / &#x60;&lt;fieldId&gt;.&lt;subfieldId&gt;&#x60; when the field had no alias. Numeric ids may be negative — calculated columns such as full name or length of service carry a negative id — so match them as signed integers, not as digits only. | [optional]
**field_name** | **string** | Field name this legacy identifier now maps to. Matches the key the report and dataset endpoints use in their responses, so it can be used as-is. | [optional]
**field_label** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**type** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**entity_name** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**qualifier** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
