import React from "react";
import InputError from "@/components/form/input/input-error";
import { Input } from "@/components/form/input/input";
import { PasswordInput } from "@/components/form/input/password-input";
import { Label } from "@/components/form/input/label";
import type { InputDivProps } from "../container/input-types";
import { InputWrapper } from "../container/input-wrapper";
import HelpTooltip from "./input-help-tool";

export default function InputText({
  label,
  name = "",
  type,
  required,
  help,
  inputDivData,
  readOnly,
  className,
  ...props
}: InputDivProps) {
  const { data, setData, errors } = inputDivData || { data: {}, setData: () => {}, errors: {} };

  const inputClassName =
    "bg-input-bg border-input-border text-input-text placeholder:text-input-placeholder hover:bg-input-hover-bg focus:bg-input-focused-bg focus:text-input-focused-text";

  return (
    <InputWrapper className={className}>
      <Label htmlFor={name}>
        {label}
        {required && <span className="text-red-500 font-bold text-xl">*</span>}
      </Label>
      {help && <HelpTooltip help={help} />}
      {type === "password" ? (
        <PasswordInput
          id={name}
          value={data[name]}
          onChange={(e) => setData(name, e.target.value)}
          readOnly={readOnly}
          className={inputClassName}
          {...props}
        />
      ) : (
        <Input
          id={name}
          type={type}
          value={data[name]}
          onChange={(e) => setData(name, e.target.value)}
          readOnly={readOnly}
          className={inputClassName}
          {...props}
        />
      )}
      <InputError message={errors?.[name]?.[0]} />
    </InputWrapper>
  );
}
