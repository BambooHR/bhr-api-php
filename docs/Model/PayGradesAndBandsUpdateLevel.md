# # PayGradesAndBandsUpdateLevel

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**level_id** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**level_name** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**compensation_type** | **string** | Not applied by this endpoint. A newly created level derives its compensation type from the group&#39;s existing compensation type (or &#x60;Salary&#x60; when the group has none); existing levels keep their compensation type unchanged. | [optional]
**min** | **float** | Pay band minimum. Accepted for round-tripping but not saved by this endpoint (see the endpoint description). | [optional]
**mid** | **float** | Pay band minimum. Accepted for round-tripping but not saved by this endpoint (see the endpoint description). | [optional]
**max** | **float** | Pay band minimum. Accepted for round-tripping but not saved by this endpoint (see the endpoint description). | [optional]
**percentage_range** | **float** | Pay band minimum. Accepted for round-tripping but not saved by this endpoint (see the endpoint description). | [optional]
**currency_code** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
