# # PayGradesAndBandsPublishedLevel

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**level_id** | **int** | Compensation level identifier. | [optional]
**level_name** | **string** | Level name. | [optional]
**min** | **float** | The employee-paid deduction amount. | [optional]
**mid** | **float** | The employee-paid deduction amount. | [optional]
**max** | **float** | The employee-paid deduction amount. | [optional]
**currency_code** | **string** | ISO currency code for the pay band values. | [optional]
**percentage_range** | [**\BhrSdk\Model\LevelsAndBandsPayBandValue**](LevelsAndBandsPayBandValue.md) | Percentage-range pay band value object; its &#x60;value&#x60; is null for min-mid-max bands. | [optional]
**compensation_type** | **string** | Compensation type for the level. | [optional]
**job_titles** | [**\BhrSdk\Model\PayGradesAndBandsPublishedJobTitle[]**](PayGradesAndBandsPublishedJobTitle.md) | Job titles assigned to this level. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
