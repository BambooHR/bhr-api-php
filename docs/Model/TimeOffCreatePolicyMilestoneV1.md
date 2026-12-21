# # TimeOffCreatePolicyMilestoneV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**accrual_begins_interval** | **int** | How long after the accrual-begins reference point this milestone takes effect, measured in the unit given by accrualBeginsType. Must be 0 when accrualBeginsType is IMMEDIATELY. |
**accrual_begins_type** | **string** | The unit used with accrualBeginsInterval to determine when this milestone begins. |
**accrual_hours** | **float** | The amount of time accrued each interval, measured in the time off category unit. Required unless accruesPerHourWorked is true. Must be between 0 and 99999.9999. | [optional]
**accrual_interval** | **string** | How often time is accrued for this milestone. |
**maximum_hours** | **float** | The maximum balance an employee may hold under this milestone. Null when there is no cap. Must be between 0 and 99999.9999. | [optional]
**maximum_carry_over** | **float** | The maximum balance that may carry over at the carryover date. Null when there is no carryover cap. Must be between 0 and 99999.9999. | [optional]
**minimum_carry_over** | **float** | The minimum balance retained at the carryover date. Null when no minimum is configured. Overridden to 0 when the parent version has negativeBalanceResetOnCarryOver true. Must be between 0 and 99999.9999. | [optional]
**accrues_per_hour_worked** | **bool** | Whether time accrues per hour worked rather than on a fixed schedule. | [optional] [default to false]
**preaccruing** | **bool** | Whether the accrual is granted at the start of the period (preaccruing) rather than at the end. | [optional] [default to false]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
