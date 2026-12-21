# # PayGradesAndBandsUpdatePayBandItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**level_id** | **int** | The compensation level ID to apply pay band values to. Required and must not be null. |
**min** | **float** | Pay band minimum. Accepted for round-tripping but not saved by this endpoint (see the endpoint description). | [optional]
**mid** | **float** | Pay band minimum. Accepted for round-tripping but not saved by this endpoint (see the endpoint description). | [optional]
**max** | **float** | Pay band minimum. Accepted for round-tripping but not saved by this endpoint (see the endpoint description). | [optional]
**percentage_range** | **float** | Pay band minimum. Accepted for round-tripping but not saved by this endpoint (see the endpoint description). | [optional]
**currency_code** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**compensation_type** | **string** | Compensation type for the level. Defaults to &#x60;Salary&#x60; when omitted. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
