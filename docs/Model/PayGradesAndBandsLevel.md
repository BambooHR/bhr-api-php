# # PayGradesAndBandsLevel

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**level_id** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**level_name** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**min** | [**\BhrSdk\Model\LevelsAndBandsPayBandValue**](LevelsAndBandsPayBandValue.md) | Minimum pay band value with its own validation state. | [optional]
**mid** | [**\BhrSdk\Model\LevelsAndBandsPayBandValue**](LevelsAndBandsPayBandValue.md) | Midpoint pay band value with its own validation state. | [optional]
**max** | [**\BhrSdk\Model\LevelsAndBandsPayBandValue**](LevelsAndBandsPayBandValue.md) | Maximum pay band value with its own validation state. | [optional]
**percentage_range** | [**\BhrSdk\Model\LevelsAndBandsPayBandValue**](LevelsAndBandsPayBandValue.md) | Percentage-range pay band value with its own validation state; its &#x60;value&#x60; is null for min-mid-max bands. | [optional]
**currency_code** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**compensation_type** | **string** | Compensation type for the level. | [optional]
**job_titles** | [**\BhrSdk\Model\PayGradesAndBandsLevelJobTitle[]**](PayGradesAndBandsLevelJobTitle.md) | Job titles assigned to this level. | [optional]
**errors** | **string[]** | Validation errors for this level. | [optional]
**warnings** | **string[]** | Validation warnings for this level. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
