# # CompensationBenchmarkDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**job_id** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**job_title** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**location_id** | **string** |  | [optional]
**location** | **string** |  | [optional]
**mercer_benchmark_details** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**survey_benchmark_details** | [**\BhrSdk\Model\CompensationBenchmarkDetailsSurveyBenchmarkDetailsInner[]**](CompensationBenchmarkDetailsSurveyBenchmarkDetailsInner.md) | Every saved survey benchmark (Mercer SMB, Comptryx, BambooHR) for this job/location, oldest first. Same item shape as mercerBenchmarkDetails. | [optional]
**company_pay_range** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**internal_job_pay_band** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**benchmark_values** | [**\BhrSdk\Model\CompensationBenchmarkDetailsBenchmarkValuesInner[]**](CompensationBenchmarkDetailsBenchmarkValuesInner.md) | All saved benchmarks for this job/location. Empty when no benchmarks exist. | [optional]
**employees** | [**\BhrSdk\Model\CompensationBenchmarkDetailEmployee[]**](CompensationBenchmarkDetailEmployee.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
