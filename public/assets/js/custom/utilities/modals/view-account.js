document.addEventListener("DOMContentLoaded", function () {
    var element = document.querySelector("#kt_create_account_stepper");
    var form = document.getElementById("kt_create_account_form");
    var formSubmitButton = document.querySelector('[data-kt-stepper-action="submit"]');
    var formContinueButton = document.querySelector('[data-kt-stepper-action="next"]');

    // Submitted student applications are for review only.
    if (form?.dataset.reviewOnly === 'true') {
        const review = new KTStepper(element);
        const lastStep = element.querySelectorAll('[data-kt-stepper-element="nav"]').length;
        const next = form.querySelector('[data-kt-stepper-action="next"]');
        const updateNavigation = () => {
            next.classList.toggle('d-none', review.getCurrentStepIndex() === lastStep);
        };

        review.on('kt.stepper.click', () => review.goTo(review.getClickedStepIndex()));
        review.on('kt.stepper.next', () => review.goNext());
        review.on('kt.stepper.previous', () => review.goPrevious());
        review.on('kt.stepper.changed', updateNavigation);
        updateNavigation();
        return;
    }

    const isProfile = form?.hasAttribute("data-student-profile");

    // Validation function
    var initValidation = function () {
        // ... your validation rules for different steps
        var validations = [];

        // Step 1
		validations.push(FormValidation.formValidation(
			form,
			{
				fields: {
					'alamat_tetap_negeri': {
						validators: {
							notEmpty: {
								message: 'Negeri diperlukan'
							}
						}
					},
					'alamat_tetap_bandar': {
						validators: {
							notEmpty: {
								message: 'Bandar diperlukan'
							}
						}
					},
					'alamat_tetap_poskod': {
						validators: {
							notEmpty: {
								message: 'Poskod diperlukan'
							},
							digits: {
								message: 'Poskod mesti mengandungi digit sahaja'
							},
							stringLength: {
								min: 5,
								max: 5,
								message: 'Poskod mesti mengandungi 5 digit sahaja'
							}
						}
					},
					'alamat_surat_menyurat': {
						validators: {
							notEmpty: {
								message: 'Alamat surat menyurat diperlukan'
							}
						}
					},
					'alamat_surat_poskod': {
						validators: {
							notEmpty: {
								message: 'Poskod diperlukan'
							},
							digits: {
								message: 'Poskod mesti mengandungi digit sahaja'
							},
							stringLength: {
								min: 5,
								max: 5,
								message: 'Poskod mesti mengandungi 5 digit sahaja'
							}
						}
					},
					// 'parlimen': {
					// 	validators: {
					// 		notEmpty: {
					// 			message: 'Parlimen diperlukan'
					// 		}
					// 	}
					// },
					
					'alamat_surat_bandar': {
						validators: {
							notEmpty: {
								message: 'Bandar diperlukan'
							}
						}
					},
					'alamat_surat_negeri': {
						validators: {
							notEmpty: {
								message: 'Negeri diperlukan'
							}
						}
					},
					'negeri_lahir': {
						validators: {
							notEmpty: {
								message: 'Negeri Lahir diperlukan'
							}
						}
					},
					'keturunan': {
						validators: {
							notEmpty: {
								message: 'Keturunan diperlukan'
							}
						}
					},
					'tel_bimbit': {
						validators: {
							notEmpty: {
								message: 'No. Telefon Bimbit diperlukan'
							},
							digits: {
								message: 'No. Telefon Bimbit mesti mengandungi digit sahaja'
							},
						}
					},
					'tel_rumah': {
						validators: {
							digits: {
								message: 'No. Telefon Rumah mesti mengandungi digit sahaja'
							},
						}
					},
					'agama': {
						validators: {
							notEmpty: {
								message: 'Agama diperlukan'
							}
						}
					},
					'emel': {
						validators: {
							regexp: {
                                regexp: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                                message: 'Bukan alamat e-mel yang sah',
                            },
							notEmpty: {
								message: 'Alamat e-mel diperlukan'
							}
						}
					},
					'no_akaun_bank': {
						validators: {
							notEmpty: {
								message: 'No. Akaun Bank diperlukan'
							},
							digits: {
								message: 'No. Akaun Bank mesti mengandungi digit sahaja'
							},
							stringLength: {
								min: 14,
								max: 14,
								message: 'No. Akaun Bank mesti mengandungi 14 digit sahaja'
							}
						}
					}
					
				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					// Bootstrap Framework Integration
					bootstrap: new FormValidation.plugins.Bootstrap5({
						rowSelector: '.fv-row',
                        eleInvalidClass: '',
                        eleValidClass: ''
					})
				}
			}
		));

		// Step 2
		var step2Validator = FormValidation.formValidation(
			form,
			{
				fields: {
					'nama_waris': {
						validators: {
							notEmpty: {
								message: 'Nama Waris diperlukan'
							}
						}
					},
					'no_kp_waris': {
						validators: {
							callback: {
								message: 'No. Kad Pengenalan diperlukan',
								callback: function (input) {
									var pasportValue = form.querySelector('[name="no_pasport_waris"]').value;
									return input.value.trim() !== '' || pasportValue.trim() !== '';
								}
							}
						}
					},
					'hubungan_waris': {
						validators: {
							notEmpty: {
								message: 'Hubungan Waris diperlukan'
							}
						}
					},
					'tel_bimbit_waris': {
						validators: {
							notEmpty: {
								message: 'No. Tel Bimbit diperlukan'
							},
							digits: {
								message: 'No. Telefon Bimbit mesti mengandungi digit sahaja'
							},
						}
					},
					'alamat_waris': {
						validators: {
							notEmpty: {
								message: 'Alamat Tetap diperlukan'
							}
						}
					},
					'alamat_poskod_waris': {
						validators: {
							notEmpty: {
								message: 'Poskod diperlukan'
							},
							digits: {
								message: 'Poskod mesti mengandungi digit sahaja'
							},
							stringLength: {
								min: 5,
								max: 5,
								message: 'Poskod mesti mengandungi 5 digit sahaja'
							}
						}
					},
					'alamat_bandar_waris': {
						validators: {
							notEmpty: {
								message: 'Bandar diperlukan'
							}
						}
					},
					'alamat_negeri_waris': {
						validators: {
							notEmpty: {
								message: 'Negeri diperlukan'
							}
						}
					},
					'pekerjaan_waris': {
						validators: {
							notEmpty: {
								message: 'Pekerjaan Waris diperlukan'
							}
						}
					},
					'pendapatan_waris': {
						validators: {
							notEmpty: {
								message: 'Pendapatan Bulanan Waris diperlukan'
							}
						}
					}
				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					// Bootstrap Framework Integration
					bootstrap: new FormValidation.plugins.Bootstrap5({
						rowSelector: '.fv-row',
                        eleInvalidClass: '',
                        eleValidClass: ''
					})
				}
			}
		);
		validations.push(step2Validator);
		var noPasportWaris = form.querySelector('[name="no_pasport_waris"]');
		if (noPasportWaris) {
			noPasportWaris.addEventListener('input', function () {
				step2Validator.revalidateField('no_kp_waris');
			});
		}

		// Step 3
		validations.push(FormValidation.formValidation(
			form,
			{
				fields: {
					'peringkat_pengajian': {
						validators: {
							notEmpty: {
								message: 'Peringkat Pengajian diperlukan'
							}
						}
					},
					'nama_kursus': {
						validators: {
							notEmpty: {
								message: 'Nama Kursus diperlukan'
							}
						}
					},
					'no_pendaftaran_pelajar': {
						validators: {
							notEmpty: {
								message: 'No. Pendaftaran Pelajar diperlukan'
							}
						}
					},
					'sesi': {
						validators: {
							notEmpty: {
								message: 'Sesi Pengajian diperlukan'
							}
						}
					},
					'tarikh_mula': {
						validators: {
							notEmpty: {
								message: 'Tarikh Mula diperlukan'
							}
						}
					},
					'tarikh_tamat': {
						validators: {
							notEmpty: {
								message: 'Tarikh Tamat diperlukan'
							}
						}
					},
					'sem_semasa': {
						validators: {
							notEmpty: {
								message: 'Semester Semasa diperlukan'
							}
						}
					},
					'tempoh_pengajian': {
						validators: {
							notEmpty: {
								message: 'Tempoh Pengajian diperlukan'
							}
						}
					},
					'bil_bulan_per_sem': {
						validators: {
							notEmpty: {
								message: 'Bil Bulan Persemester diperlukan'
							}
						}
					},
					'mod': {
						validators: {
							notEmpty: {
								message: 'Mod Pengajian diperlukan'
							}
						}
					},
					'sumber_biaya': {
						validators: {
							notEmpty: {
								message: 'Sumber Biaya diperlukan'
							}
						}
					}
				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					// Bootstrap Framework Integration
					bootstrap: new FormValidation.plugins.Bootstrap5({
						rowSelector: '.fv-row',
                        eleInvalidClass: '',
                        eleValidClass: ''
					})
				}
			}
		));	

        // The fourth profile step only contains optional document replacements.
        if (isProfile) return validations;

		// Step 4
		validations.push(FormValidation.formValidation(
			form,
			{
				fields: {
					// 'amaun_yuran': {
					// 	validators: {
					// 		notEmpty: {
					// 			message: 'Amaun Yuran diperlukan'
					// 		}
					// 	}
					// },
					// 'amaun_wang_saku': {
					// 	validators: {
					// 		notEmpty: {
					// 			message: 'Amaun Wang Saku diperlukan'
					// 		}
					// 	}
					// }
				},

				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					// Bootstrap Framework Integration
					bootstrap: new FormValidation.plugins.Bootstrap5({
						rowSelector: '.fv-row',
                        eleInvalidClass: '',
                        eleValidClass: ''
					})
				}
			}
		));
		
		// Step 5
		validations.push(FormValidation.formValidation(
			form,
			{
				fields: {
					'akaunBank': {
						validators: {
							...(form.simpanDokumen ? {
								callback: {
									message: 'Salinan Bank diperlukan',
									callback: ({ element }) => element.dataset.tersimpan === '1' || element.files.length > 0
								}
							} : { notEmpty: { message: 'Salinan Bank diperlukan' } }),
							file: {
								extension: 'jpeg,jpg,png,pdf',
								type: 'image/jpeg,image/png,application/pdf,application/octet-stream',
								maxSize: 2 * 1024 * 1024, // Convert maxSize to bytes
								message: 'Fail tidak sah. Sila semak format dan saiz fail.',
							}
						}
					},
				
					'suratTawaran': {
						validators: {
							...(form.simpanDokumen ? {
								callback: {
									message: 'Salinan Surat Tawaran diperlukan',
									callback: ({ element }) => element.dataset.tersimpan === '1' || element.files.length > 0
								}
							} : { notEmpty: { message: 'Salinan Surat Tawaran diperlukan' } }),
							file: {
								extension: 'jpeg,jpg,png,pdf',
								type: 'image/jpeg,image/png,application/pdf,application/octet-stream',
								maxSize: 2 * 1024 * 1024, // Convert maxSize to bytes
								message: 'Fail tidak sah. Sila semak format dan saiz fail.',
							}
						}
					},
					
					'akuanPendapatan': {
						validators: {
							file: {
								extension: 'jpeg,jpg,png,pdf',
								type: 'image/jpeg,image/png,application/pdf,application/octet-stream',
								maxSize: 2 * 1024 * 1024, // Convert maxSize to bytes
								message: 'Fail tidak sah. Sila semak format dan saiz fail.',
							}
						}
					}
				},


				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					// Bootstrap Framework Integration
					bootstrap: new FormValidation.plugins.Bootstrap5({
						rowSelector: '.fv-row',
                        eleInvalidClass: '',
                        eleValidClass: ''
					})
				}
			}
		));

		// Step 6
		validations.push(FormValidation.formValidation(
			form,
			{
				fields: {
					'perakuan': {
						validators: {
							notEmpty: {
								message: 'Anda mesti bersetuju dengan terma dan syarat'
							}
						}
					}
				},

				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					// Bootstrap Framework Integration
					bootstrap: new FormValidation.plugins.Bootstrap5({
						rowSelector: '.fv-row',
                        eleInvalidClass: '',
                        eleValidClass: ''
					})
				}
			}
		));

        return validations;
    };

    var handleStepperEvents = function () {
        var stepper = new KTStepper(element);

        // Click event
		stepper.on("kt.stepper.click", async function (stepper) {
			// Get the current step index
			var currentStepIndex = stepper.getCurrentStepIndex();
			// console.log("Current Step: " + currentStepIndex);
		
			// Validate form only when moving to the next step
			var validationStatus = {};  // Object to store validation status for each step
			var firstInvalidStep = null;  // Variable to store the first invalid step
		
			// Validate each step asynchronously
			for (var i = 1; i <= 6; i++) {
				var validator = validations[i - 1];
		
				if (validator) {
					try {
						// Wait for the validation promise to resolve
						var status = await validator.validate();
						validationStatus[i] = status;
						console.log("Step " + i + " - Validation Status:", status);
		
						// If there is an invalid step, mark it and break out of the loop
						if (status !== "Valid") {
							firstInvalidStep = i;
							break;
						}
						
		
					} catch (error) {
						// Handle any errors that occur during validation
						validationStatus[i] = "Error";
						console.error("Step " + i + " - Validation Error:", error);
					}
				} else {
					validationStatus[i] = "Undefined";  // or handle the case where validator is not defined
					console.log("Step " + i + " - Validation Status: Undefined");
				}
			}
			// If the clicked step is valid or it is a step before the first invalid step, proceed
			var clickedStepIndex = stepper.getClickedStepIndex();
			// console.log("Clicked Step: " + clickedStepIndex);
			// console.log("firstInvalid Step: " + firstInvalidStep);

			if (validationStatus[clickedStepIndex] === "Valid" || (firstInvalidStep !== null && clickedStepIndex < firstInvalidStep)) {
				stepper.goTo(clickedStepIndex);
			} else {
				var mod = form.querySelector('[name="mod"]').value;
				var sumber = form.querySelector('[name="sumber_biaya"]').value;
			
				if (sumber === '1') {
					validationStatus[clickedStepIndex] = "Invalid";
					status = "Tidak";
				}
			
				// console.log("firstInvalid Step: " + firstInvalidStep);

				if ((validationStatus[clickedStepIndex] === "Invalid") && status === "Tidak") {
					// Handle validation error for specific case
					Swal.fire({
						text: "Tidak layak.",
						icon: "error",
						buttonsStyling: false,
						confirmButtonText: "Ok",
						customClass: {
							confirmButton: "btn btn-light",
						},
					}).then(function () {
						stepper.goTo(4); // Go back to step 4                    
						KTUtil.scrollTop();
					});
				} else {
					// Show a general error message for other cases
					Swal.fire({
						text: "Sila isi maklumat langkah " + (firstInvalidStep !== null ? firstInvalidStep : clickedStepIndex),
						icon: "error",
						buttonsStyling: false,
						confirmButtonText: "Ok",
						customClass: {
							confirmButton: "btn btn-light",
						},
					});
					stepper.goTo(firstInvalidStep);
				}
			}
			
			
		});
		
        // Next event
        stepper.on("kt.stepper.next", async function (stepper) {
            if (stepper.getCurrentStepIndex() === 5 && form.simpanDokumen) {
                if (!await form.simpanDokumen() || stepper.getCurrentStepIndex() !== 5) return;
            }
            // Validate form before change stepper step
            var currentStepIndex = stepper.getCurrentStepIndex();
            var validator = validations[currentStepIndex - 1];
        
            if (validator) {
                validator.validate().then(function (status) {
                    if (status === "Valid") {
                        stepper.goNext();
                    } else {
						Swal.fire({
							text: "Sila lengkapkan maklumat yang diperlukan.",
							icon: "error",
							buttonsStyling: false,
							confirmButtonText: "Ok",
							customClass: {
								confirmButton: "btn btn-light"
							}
						}).then(function () {
							KTUtil.scrollTop();
						});
					}
                });
            } else {
                stepper.goNext();
            }
        });
        
        // Prev event
        stepper.on('kt.stepper.previous', function (stepper) {
            // Validate form before changing stepper step
            var currentStepIndex = stepper.getCurrentStepIndex();
            var validator = validations[currentStepIndex - 1];

            if (validator) {
                validator.validate().then(function (status) {
					// console.log(status);
                    // if (status === 'Valid') {
                        stepper.goPrevious();
                        KTUtil.scrollTop();
                    // } else {
                    //     Swal.fire({
                    //         text: "Please complete the required information.",
                    //         icon: "error",
                    //         buttonsStyling: false,
                    //         confirmButtonText: "Ok",
                    //         customClass: {
                    //             confirmButton: "btn btn-light",
                    //         },
                    //     }).then(function () {
                    //         KTUtil.scrollTop();
                    //     });
                    // }
                });
            } else {
                stepper.goPrevious();
                KTUtil.scrollTop();
            }
        });

        // Stepper change event
        stepper.on('kt.stepper.changed', function (stepper) {
            // Validate form before changing stepper step
            var currentStepIndex = stepper.getCurrentStepIndex();
            var validator = validations[currentStepIndex - 1];

            if (validator) {
                validator.validate().then(function (status) {
                    handleStepChange(stepper, status);
                });
            } else {
                handleStepChange(stepper, 'Valid');
            }
        });
    };

    if (isProfile) {
        const profile = new KTStepper(element);
        const checks = formSubmitButton ? initValidation() : [];
        let navigating = false;

        async function navigate(target) {
            if (navigating) return;
            navigating = true;
            try {
                const current = profile.getCurrentStepIndex();
                for (let step = current; step < target && step <= checks.length; step++) {
                    if (await checks[step - 1].validate() !== 'Valid') {
                        profile.goTo(step);
                        Swal.fire({ icon: 'error', text: 'Sila lengkapkan maklumat langkah ' + step + '.' });
                        return;
                    }
                }
                profile.goTo(target);
                KTUtil.scrollTop();
            } finally {
                navigating = false;
            }
        }

        profile.on('kt.stepper.click', () => navigate(profile.getClickedStepIndex()));
        profile.on('kt.stepper.next', () => navigate(profile.getNextStepIndex()));
        profile.on('kt.stepper.previous', () => navigate(profile.getPreviousStepIndex()));
        return;
    }

    // Move this line after the initValidation function definition
    var validations = initValidation();

    // Handle step change function
    var handleStepChange = function (stepper, validationStatus) {
        var formSubmitButton = document.querySelector('[data-kt-stepper-action="submit"]');
        var formContinueButton = document.querySelector('[data-kt-stepper-action="next"]');
    
        // if (validationStatus === 'Valid') {
            // Validation successful
		console.log("Current Step: " + stepper.getCurrentStepIndex());
            if (stepper.getCurrentStepIndex() === 6) {
                formSubmitButton.classList.remove('d-none');
                formSubmitButton.classList.add('d-inline-block');
                formContinueButton.classList.add('d-none');
            } else if (stepper.getCurrentStepIndex() === 7) {
                formSubmitButton.classList.add('d-none');
                formContinueButton.classList.add('d-none');
            } else if (stepper.getCurrentStepIndex() === 4) {
                // Handle specific logic for step 4
                var sumber = form.querySelector('[name="sumber_biaya"]').value;
    
                if (sumber === '1') {
					formContinueButton.classList.add('d-none'); // hide the continue button
					
				}  
				
            } 
			
			else {
                formSubmitButton.classList.remove('d-inline-block');
                formSubmitButton.classList.remove('d-none');
                formContinueButton.classList.remove('d-none');
            }
        // } 
        // else {
        //     // Validation failed
        //     Swal.fire({
        //         text: "Please complete the required information.",
        //         icon: "error",
        //         buttonsStyling: false,
        //         confirmButtonText: "Ok",
        //         customClass: {
        //             confirmButton: "btn btn-light",
        //         },
        //     }).then(function () {
        //         KTUtil.scrollTop();
        //     });
    
        //     stepper.off("kt.stepper.click"); // Disable click event for other steps on validation failure
        // }
    };
    
    // Initialize Stepper and handle events
    handleStepperEvents();
});
