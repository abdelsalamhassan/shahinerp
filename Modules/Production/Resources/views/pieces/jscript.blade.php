<script>
    function getPreparationStatus(piece) {
        let fieldsArr = [];
        if (piece.preparation_date) {
            fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="Completed At ${piece.preparation_date} By: ${piece.preparation_user.name} in Area: ${piece.preparation_area.en_name}"></i>`);
        } else {
            fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_preparation_complete">
                    <i class="fa fa-check"></i>
                </button>`);
        }

        if (piece.preparation_qc_status_id === null) {
            fieldsArr.push(piece.preparation_date ? `
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_preparation_qc">
                    <i class="fa fa-check"></i>
                </button>` : `
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
        } else if (piece.preparation_qc_status_id == 1) {
            fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="QC Accepted at ${piece.preparation_qc_date}, by ${piece.preparation_qc_inspector.name}, Notes : ${piece.preparation_qc_note}"></i>`)
        } else if (piece.preparation_qc_status_id == 2) {
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger"
                   title="QC Rejected at ${piece.preparation_qc_date}, by ${piece.preparation_qc_inspector.name}, Notes : ${piece.preparation_qc_note}"></i>`)
        } else if (piece.preparation_qc_status_id == 3) {
            fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_preparation_qc"
                        title="QC put piece Onhold at ${piece.preparation_qc_date}, by ${piece.preparation_qc_inspector.name}, Notes : ${piece.preparation_qc_note}">
                    <i class="fa fa-pause"></i>
                </button>`)
        } else if (piece.preparation_qc_status_id == 4) {
            fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_preparation_qc"
                        title="QC returned piece to Preparation at ${piece.preparation_qc_date}, by ${piece.preparation_qc_inspector.name}, Notes : ${piece.preparation_qc_note}"
                        ${piece.preparation_date ? '' : 'disabled'}>
                <i class="fa fa-repeat"></i>
                </button>`)
        }
        return fieldsArr;
    }

    // Global timer storage
    const statusTimers = {
        preparation: initializeTimers(),
        preparation_qc: initializeTimers(),
        fitup: initializeTimers(),
        welding: initializeTimers(),
        painting: initializeTimers(),
        packing: initializeTimers(),
        shipping: initializeTimers(),
        delivery: initializeTimers(),
    };

    // Initialize timers for each status
    function initializeTimers() {
        const timerElements = {};

        setInterval(() => {
            const currentTime = new Date();

            for (const [timerId, startDate] of Object.entries(timerElements)) {
                const timerElement = document.getElementById(timerId);
                if (timerElement) {
                    const timeDifference = currentTime - new Date(startDate);
                    timerElement.innerText = formatTimeDifference(timeDifference);
                }
            }
        }, 1000);

        return timerElements;
    }

    // Format time difference as HH:MM:SS
    function formatTimeDifference(timeDifference) {
        const seconds = Math.floor((timeDifference / 1000) % 60);
        const minutes = Math.floor((timeDifference / 1000 / 60) % 60);
        const hours = Math.floor((timeDifference / 1000 / 60 / 60));
        return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }

    // Get Preparation Timer
    function getPreparationStatusTimer(piece) {
        return generateTimer({
            piece,
            startDateField: 'created_at',
            endDateField: 'preparation_date',
            timerType: 'preparation',
        });
    }

    // Get QC Preparation Timer
    // function getPreparationQCTimer(piece) {
    //     if (piece.preparation_date) {
    //
    //         return generateTimer({
    //             piece,
    //             startDateField: 'preparation_date',
    //             endDateField: 'preparation_qc_date',
    //             timerType: 'preparation_qc',
    //         });
    //     }
    //     return [];
    // }

    // Get Fitup Timer
    function getFitupStatusTimer(piece) {
        const fieldsArr = [];

        if (piece.mark.is_fitup) {
            if (piece.preparation_qc_date && piece.preparation_qc_status_id === 1) {
                fieldsArr.push(
                    generateTimer({
                        piece,
                        startDateField: 'preparation_qc_date',
                        endDateField: 'fit_up_date',
                        timerType: 'fitup',
                    })
                );
            }
        } else {
            fieldsArr.push(
                `<i class="fa fa-times-circle fa-2x text-danger" title="Fit-up is not required"></i>`
            );
        }

        return fieldsArr;
    }

    // Get Welding Timer
    function getWeldingStatusTimer(piece) {
        const fieldsArr = [];

        if (piece.mark.is_fitup) {
            if (piece.fit_up_qc_date && piece.fit_up_qc_status_id === 1) {
                fieldsArr.push(
                    generateTimer({
                        piece,
                        startDateField: 'fit_up_qc_date',
                        endDateField: 'welding_date',
                        timerType: 'welding',
                    })
                );
            }
        } else {
            fieldsArr.push(
                `<i class="fa fa-times-circle fa-2x text-danger" title="Welding is not required"></i>`
            );
        }

        return fieldsArr;
    }

    // Get Painting Timer
    function getPaintingStatusTimer(piece) {


        const fieldsArr = [];
        if(piece.mark.is_painted)
        {

            try {
                // Check prerequisites for painting timer
                if (
                    (piece.galvanize_receive_qc_date && piece.galvanize_receive_qc_status_id === 1) ||
                    (piece.welding_qc_date && piece.welding_qc_status_id === 1) ||
                    (piece.preparation_qc_date && piece.preparation_qc_status_id === 1 && !piece.mark.is_fitup && !piece.mark.is_galvanized)
                ) {
                    const paintingStartDate =
                        piece.galvanize_receive_qc_date || piece.welding_qc_date || piece.preparation_qc_date;
                    const paintingEndDate = new Date(piece.paint_date);

                    const startDate = new Date(paintingStartDate);

                    if (isNaN(startDate.getTime())) {
                        throw new Error("Invalid date format for painting start");
                    }

                    if (piece.paint_date) {
                        // If painting is completed, calculate and display the duration
                        const timeDifference = paintingEndDate - startDate;

                        const seconds = Math.floor((timeDifference / 1000) % 60);
                        const minutes = Math.floor((timeDifference / 1000 / 60) % 60);
                        const hours = Math.floor((timeDifference / 1000 / 60 / 60));

                        const timeString = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                        fieldsArr.push(`<i class="text-primary" style="font-weight: bold;font-family:'Cambria Math'; ">${timeString}</i>  `);
                    } else {
                        // If painting is not yet completed, set up a real-time timer
                        const timerId = `painting-timer-${piece.id}`;
                        fieldsArr.push(`<i id="${timerId}"></i>`);
                        statusTimers.painting[timerId] = paintingStartDate; // Add to the global timer tracking
                    }
                }
            } catch (error) {
                console.error(error.message);
            }

            return fieldsArr;
        }else
        {
            fieldsArr.push(
                `<i class="fa fa-times-circle fa-2x text-danger" title="Painting is not required"></i>`
            );
            return fieldsArr;

        }


    }

    function getPackingStatusTimer(piece) {
        const fieldsArr = [];

        try {
            // Determine the start date for packing
            let packingStartDate = null;

            if (piece.mark.is_painted === 1) {
                // If the piece requires painting
                if (piece.paint_date && piece.paint_qc_status_id === 1) {
                    packingStartDate = new Date(piece.paint_date); // Use paint_date as the start date
                } else {
                    return fieldsArr; // Do not start the timer if painting is incomplete
                }
            } else if (piece.mark.is_galvanized === 1) {
                // If the piece requires galvanizing
                if (piece.galvanize_receive_qc_date && piece.galvanize_receive_qc_status_id === 1) {
                    packingStartDate = new Date(piece.galvanize_receive_qc_date); // Use galvanize_receive_qc_date
                } else {
                    return fieldsArr; // Do not start the timer if galvanizing is incomplete
                }
            } else if (piece.mark.is_fitup === 1) {
                // If the piece requires fit-up
                if (piece.welding_qc_date && piece.welding_qc_status_id === 1) {
                    packingStartDate = new Date(piece.welding_qc_date); // Use welding_qc_date
                } else {
                    return fieldsArr; // Do not start the timer if fit-up is incomplete
                }
            } else if (piece.preparation_qc_date && piece.preparation_qc_status_id === 1) {
                // Fallback to preparation_qc_date if no other conditions apply
                packingStartDate = new Date(piece.preparation_qc_date);
            } else {
                return fieldsArr; // Do not start the timer if preparation is incomplete
            }

            const packingEndDate = piece.packing_date ? new Date(piece.packing_date) : null;

            if (packingEndDate) {
                // Packing is completed; calculate and display the duration
                const timeDifference = packingEndDate - packingStartDate;
                const timeString = formatTimeDifference(timeDifference);

                fieldsArr.push(`<i class="text-primary" style="font-weight: bold;font-family:'Cambria Math'; ">${timeString}</i>`);
            } else {
                // Packing is in progress; set up a live timer
                const timerId = `packing-timer-${piece.id}`;
                fieldsArr.push(`<i id="${timerId}"></i>`);
                statusTimers.packing[timerId] = packingStartDate;
            }
        } catch (error) {
            console.error(`[Packing Timer Error]: Piece ID ${piece.id} - ${error.message}`);
        }

        return fieldsArr;
    }

    function getShippingStatusTimer(piece) {
        if ( piece.packing_date) {
            return generateTimer({
                piece,
                startDateField: 'packing_date',
                endDateField: 'shipping_date',
                timerType: 'packing',
            });
        }
        return [];
    }

    function getDeliveryStatusTimer(piece) {
        if (piece.shipping_date) {
            // If shipping is completed but delivery is not, start the timer
            return generateTimer({
                piece,
                startDateField: 'shipping_date',
                endDateField: 'delivery_date',
                timerType: 'delivery',
            });
        }

        return []; // Return an empty array if prerequisites are not met
    }


    // Generate Timer (Reusable Function)
    function generateTimer({ piece, startDateField, fallbackStartDateField = [], endDateField, timerType }) {
        const fieldsArr = [];

        try {
            const startDate = new Date(
                piece[startDateField] || fallbackStartDateField.find((field) => piece[field])
            );
            const endDate = piece[endDateField] ? new Date(piece[endDateField]) : null;

            if (isNaN(startDate.getTime())) {
                throw new Error(`Invalid start date for ${timerType} timer`);
            }

            if (endDate) {
                const timeDifference = endDate - startDate;
                const timeString = formatTimeDifference(timeDifference);
                fieldsArr.push(`<i class="text-primary" style="font-weight: bold;font-family:'Cambria Math'; "> ${timeString}</i> `);
            } else {
                const timerId = `${timerType}-timer-${piece.id} `;
                fieldsArr.push(`<i id="${timerId}"></i>`);
                statusTimers[timerType][timerId] = startDate;
            }
            // Another else for different color for example red if it takes more than 30 minutes
        // else {
        //         const timerId = `${timerType}-timer-${piece.id}`;
        //
        //         // Add the timer field with an initial green color
        //         fieldsArr.push(`<i id="${timerId}" style="color: green;"></i>`);
        //
        //         // Store the timer start date
        //         statusTimers[timerType][timerId] = startDate;
        //
        //         // Function to update the timer color dynamically
        //         setInterval(() => {
        //             const currentTime = new Date();
        //             const elapsedTime = (currentTime - new Date(startDate)) / (1000 * 60); // Time in minutes
        //
        //             const timerElement = document.getElementById(timerId);
        //             if (timerElement) {
        //                 // Change color based on elapsed time
        //                 if (elapsedTime > 30) {
        //                     timerElement.style.color = 'red';
        //                 } else {
        //                     timerElement.style.color = 'green';
        //                 }
        //             }
        //         }, 1000); // Check every second
        } catch (error) {
            console.error(`[${timerType} Timer Error]:`, error.message);
        }

        return fieldsArr;
    }


    function getFetupStatus(piece) {
        let fieldsArr = [];
        if (piece.mark.is_fitup) {
            if (piece.fit_up_date) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="Completed At ${piece.fit_up_date} By: ${piece.fit_up_user.name} in Area: ${piece.fit_up_area.en_name}"></i>`);
            } else if ((piece.preparation_qc_status_id == 1) && !piece.fit_up_date) {
                fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_complete">
                    <i class="fa fa-check"></i>
                </button>`)
            } else {
                fieldsArr.push(`
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
            }

            if (piece.fit_up_qc_status_id === null) {
                fieldsArr.push(piece.fit_up_date ? `
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_qc">
                    <i class="fa fa-check"></i>
                </button>` : `
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
            } else if (piece.fit_up_qc_status_id == 1) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="QC Accepted at ${piece.fit_up_qc_date}, by ${piece.fit_up_qc_inspector.name}, Notes : ${piece.fit_up_qc_note}"></i>`)
            } else if (piece.fit_up_qc_status_id == 2) {
                fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger"
                   title="QC Rejected at ${piece.fit_up_qc_date}, by ${piece.fit_up_qc_inspector.name}, Notes : ${piece.fit_up_qc_note}"></i>`)
            } else if (piece.fit_up_qc_status_id == 3) {
                fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_fitup_qc"
                        title="QC put piece Onhold at ${piece.fit_up_qc_date}, by ${piece.fit_up_qc_inspector.name}, Notes : ${piece.fit_up_qc_note}">
                    <i class="fa fa-pause"></i>
                </button>`)
            } else if (piece.fit_up_qc_status_id == 4) {
                fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_qc"
                        title="QC returned piece to fitup at ${piece.fit_up_qc_date}, by ${piece.fit_up_qc_inspector.name}, Notes : ${piece.fit_up_qc_note}"
                        ${piece.fit_up_date ? '' : 'disabled'}>
                <i class="fa fa-repeat"></i>
                </button>`)
            }

        } else
        {
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Fit-Up is not required"></i>`);
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Fit-Up is not required"></i>`);
        }
        return fieldsArr;
    }

    function getWeldingStatus(piece) {
        let fieldsArr = [];
        if (piece.mark.is_fitup) {
            if (piece.welding_date) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                       title="Completed At ${piece.welding_date} By: ${piece.welding_user.name} in Area: ${piece.welding_area.en_name}"></i>`)
            } else if (((piece.fit_up_qc_status_id == 1) && !piece.welding_date) || (!piece.mark.is_fitup && !piece.welding_date && (piece.preparation_qc_status_id == 1))) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_complete">
                        <i class="fa fa-check"></i>
                    </button>`)
            } else {
                fieldsArr.push(`
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                        <i class="fa fa-hourglass-half"></i>
                    </button>`)
            }

            if (piece.welding_qc_status_id === null) {
                fieldsArr.push(piece.welding_date ? `
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_qc">
                        <i class="fa fa-check"></i>
                    </button>` : `
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                        <i class="fa fa-hourglass-half"></i>
                    </button>`)
            } else if (piece.welding_qc_status_id == 1) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                       title="QC Accepted at ${piece.welding_qc_date}, by ${piece.welding_qc_inspector.name}, Notes : ${piece.welding_qc_note}"></i>`)
            } else if (piece.welding_qc_status_id == 2) {
                fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger"
                       title="QC Rejected at ${piece.welding_qc_date}, by ${piece.welding_qc_inspector.name}, Notes : ${piece.welding_qc_note}"></i>`)
            } else if (piece.welding_qc_status_id == 3) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_welding_qc"
                            title="QC put piece Onhold at ${piece.welding_qc_date}, by ${piece.welding_qc_inspector.name}, Notes : ${piece.welding_qc_note}">
                        <i class="fa fa-pause"></i>
                    </button>`)
            } else if (piece.welding_qc_status_id == 4) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_qc"
                            title="QC returned piece to fitup at ${piece.welding_qc_date}, by ${piece.welding_qc_inspector.name}, Notes : ${piece.welding_qc_note}"
                            ${piece.welding_date ? '' : 'disabled'}>
                    <i class="fa fa-repeat"></i>
                    </button>`)
            }
        }
        else
        {
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Welding is not required"></i>`);
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Welding is not required"></i>`);
        }
        return fieldsArr;
    }

    function getGalvanizationStatus(piece) {
        let fieldsArr = [];
        if (piece.mark.is_galvanized) {
            //Galvanization Send check
            if (piece.galvanize_send_date) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="Completed At ${piece.galvanize_send_date} By: ${piece.galvanize_send_user.name}"></i>`)
            } else if ((((piece.welding_qc_status_id == 1) || (piece.preparation_qc_status_id == 1 && !piece.mark.is_fitup)) && !piece.galvanize_send_date)) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_send">
                        <i class="fa fa-check"></i>
                    </button>`)
            } else {
                fieldsArr.push(`
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                        <i class="fa fa-hourglass-half"></i>
                    </button>`)
            }

            //Galvanization Send QC check
            if (piece.galvanize_send_qc_status_id === null) {
                fieldsArr.push(piece.galvanize_send_date ? `
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_send_qc">
                        <i class="fa fa-check"></i>
                    </button>` : `
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                        <i class="fa fa-hourglass-half"></i>
                    </button>`)
            } else if (piece.galvanize_send_qc_status_id == 1) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="QC Accepted at ${piece.galvanize_send_qc_date}, by ${piece.galvanize_send_qc_inspector.name}, Notes : ${piece.galvanize_send_qc_note}"></i>`)
            } else if (piece.galvanize_send_qc_status_id == 2) {
                fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger"
                   title="QC Rejected at ${piece.galvanize_send_qc_date}, by ${piece.galvanize_send_qc_inspector.name}, Notes : ${piece.galvanize_send_qc_note}"></i>`)
            } else if (piece.galvanize_send_qc_status_id == 3) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_galvanize_send_qc"
                            title="QC put piece Onhold at ${piece.galvanize_send_qc_date}, by ${piece.galvanize_send_qc_inspector.name}, Notes : ${piece.galvanize_send_qc_note}">
                        <i class="fa fa-pause"></i>
                    </button>`)
            } else if (piece.galvanize_send_qc_status_id == 4) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_send_qc"
                            title="QC returned piece to fitup at ${piece.galvanize_send_qc_date}, by ${piece.galvanize_send_qc_inspector.name}, Notes : ${piece.galvanize_send_qc_note}"
                            ${piece.galvanize_send_date ? '' : 'disabled'}>
                    <i class="fa fa-repeat"></i>
                    </button>`)
            }

//Galvanization Receive check
            if (piece.galvanize_receive_date) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="Completed At ${piece.galvanize_receive_date} By: ${piece.galvanize_receive_user.name}"></i>`)
            } else if ((piece.galvanize_send_qc_status_id == 1) && !piece.galvanize_receive_date) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_receive">
                        <i class="fa fa-check"></i>
                    </button>`)
            } else {
                fieldsArr.push(`
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                        <i class="fa fa-hourglass-half"></i>
                    </button>`)
            }

            //Galvanization Receive QC check
            if (piece.galvanize_receive_qc_status_id === null) {
                fieldsArr.push(piece.galvanize_receive_date ? `
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_receive_qc">
                        <i class="fa fa-check"></i>
                    </button>` : `
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                        <i class="fa fa-hourglass-half"></i>
                    </button>`)
            } else if (piece.galvanize_receive_qc_status_id == 1) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="QC Accepted at ${piece.galvanize_receive_qc_date}, by ${piece.galvanize_receive_qc_inspector.name}, Notes : ${piece.galvanize_receive_qc_note}"></i>`)
            } else if (piece.galvanize_receive_qc_status_id == 2) {
                fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger"
                   title="QC Rejected at ${piece.galvanize_receive_qc_date}, by ${piece.galvanize_receive_qc_inspector.name}, Notes : ${piece.galvanize_receive_qc_note}"></i>`)
            } else if (piece.galvanize_receive_qc_status_id == 3) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_galvanize_receive_qc"
                            title="QC put piece Onhold at ${piece.galvanize_receive_qc_date}, by ${piece.galvanize_receive_qc_inspector.name}, Notes : ${piece.galvanize_receive_qc_note}">
                        <i class="fa fa-pause"></i>
                    </button>`)
            } else if (piece.galvanize_receive_qc_status_id == 4) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_receive_qc"
                            title="QC returned piece to fitup at ${piece.galvanize_receive_qc_date}, by ${piece.galvanize_receive_qc_inspector.name}, Notes : ${piece.galvanize_receive_qc_note}"
                            ${piece.galvanize_receive_date ? '' : 'disabled'}>
                    <i class="fa fa-repeat"></i>
                    </button>`)
            }
        } else if (piece.mark.is_preGalvanized) {
            fieldsArr.push(` <i class="fa fa-check-circle fa-2x text-success" title="Piece Is Pre Galvanized"></i> `)
            fieldsArr.push(` <i class="fa fa-check-circle fa-2x text-success" title="Piece Is Pre Galvanized"></i> `)
            fieldsArr.push(` <i class="fa fa-check-circle fa-2x text-success" title="Piece Is Pre Galvanized"></i> `)
            fieldsArr.push(` <i class="fa fa-check-circle fa-2x text-success" title="Piece Is Pre Galvanized"></i> `)
        }
        else {
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Galvanized is not required"></i>`);
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Galvanized is not required"></i>`);
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Galvanized is not required"></i>`);
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Galvanized is not required"></i>`);
        }
        return fieldsArr;
    }

    function getPaintingStatus(piece) {
        let fieldsArr = [];
        if (piece.mark.is_painted) {
            //Painting check
            if (piece.paint_date) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="Completed At ${piece.paint_date} By: ${piece.paint_user.name}"></i>`)
            } else if ((piece.galvanize_receive_qc_status_id == 1 || (piece.welding_qc_status_id == 1  || (piece.preparation_qc_status_id == 1 && !piece.mark.is_fitup)) && !piece.mark.is_galvanized) && !piece.paint_date) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_complete">
                        <i class="fa fa-check"></i>
                    </button>`)
            } else {
                fieldsArr.push(`
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                        <i class="fa fa-hourglass-half"></i>
                    </button>`)
            }

            //Painting QC check
            if (piece.paint_qc_status_id === null) {
                fieldsArr.push(piece.paint_date ? `
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_qc">
                        <i class="fa fa-check"></i>
                    </button>` : `
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                        <i class="fa fa-hourglass-half"></i>
                    </button>`)
            } else if (piece.paint_qc_status_id == 1) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="QC Accepted at ${piece.paint_qc_date}, by ${piece.paint_qc_inspector.name}, Notes : ${piece.paint_qc_note}"></i>`)
            } else if (piece.paint_qc_status_id == 2) {
                fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger"
                   title="QC Rejected at ${piece.paint_qc_date}, by ${piece.paint_qc_inspector.name}, Notes : ${piece.paint_qc_note}"></i>`)
            } else if (piece.paint_qc_status_id == 3) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_paint_qc"
                            title="QC put piece Onhold at ${piece.paint_qc_date}, by ${piece.paint_qc_inspector.name}, Notes : ${piece.paint_qc_note}">
                        <i class="fa fa-pause"></i>
                    </button>`)
            } else if (piece.paint_qc_status_id == 4) {
                fieldsArr.push(`
                    <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_qc"
                            title="QC returned piece to fitup at ${piece.paint_qc_date}, by ${piece.paint_qc_inspector.name}, Notes : ${piece.paint_qc_note}"
                            ${piece.paint_date ? '' : 'disabled'}>
                    <i class="fa fa-repeat"></i>
                    </button>`)
            }

        } else {
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Painting is not required"></i>`);
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Painting is not required"></i>`);
        }
        return fieldsArr;
    }

    function getPackingStatus(piece) {
        let fieldsArr = [];
            //Packing check
            if (piece.packing_date) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="Completed At ${piece.packing_date} By: ${piece.packing_user.name}"></i>`)
            } else {
                fieldsArr.push(`
                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                        <i class="fa fa-hourglass-half"></i>
                    </button>`)
            }

            //Packing QC check
            // if (piece.packing_qc_status_id === null) {
            //     fieldsArr.push(piece.packing_date ? `
            //         <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_packing_qc" disabled>
            //             <i class="fa fa-check"></i>
            //         </button>` : `
            //         <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
            //             <i class="fa fa-hourglass-half"></i>
            //         </button>`)
            // } else if (piece.packing_qc_status_id == 1) {
            //     fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success" disabled
            //        title="QC Accepted at ${piece.packing_qc_date}, by ${piece.packing_qc_inspector.name}, Notes : ${piece.packing_qc_note}"></i>`)
            // } else if (piece.packing_qc_status_id == 2) {
            //     fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" disabled
            //        title="QC Rejected at ${piece.packing_qc_date}, by ${piece.packing_qc_inspector.name}, Notes : ${piece.packing_qc_note}"></i>`)
            // } else if (piece.packing_qc_status_id == 3) {
            //     fieldsArr.push(`
            //         <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_packing_qc" disabled
            //                 title="QC put piece Onhold at ${piece.packing_qc_date}, by ${piece.packing_qc_inspector.name}, Notes : ${piece.packing_qc_note}">
            //             <i class="fa fa-pause"></i>
            //         </button>`)
            // } else if (piece.packing_qc_status_id == 4) {
            //     fieldsArr.push(`
            //         <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_packing_qc" disabled
            //                 title="QC returned piece to packing at ${piece.packing_qc_date}, by ${piece.packing_qc_inspector.name}, Notes : ${piece.packing_qc_note}"
            //                 ${piece.paint_date ? '' : 'disabled'}>
            //         <i class="fa fa-repeat"></i>
            //         </button>`)
            // }


        return fieldsArr;
    }

    // function getStoringInStatus(piece) {
    //     let fieldsArr = [];
    //         //Storing check
    //         if (piece.storing_in_date) {
    //             fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success" disabled
    //                title="Completed At ${piece.storing_in_date} By: ${piece.storing_in_user.name}"></i>`)
    //         }/* else if ((piece.galvanize_receive_qc_status_id == 1 || (piece.welding_qc_status_id == 1) && !piece.mark.is_galvanized) && !piece.paint_date && !piece.storing_date) {
    //             fieldsArr.push(`
    //                 <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_storing_complete">
    //                     <i class="fa fa-check"></i>
    //                 </button>`)
    //         }*/ else {
    //             fieldsArr.push(`
    //                 <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
    //                     <i class="fa fa-hourglass-half"></i>
    //                 </button>`)
    //         }
    //
    //     return fieldsArr;
    // }

    // function getStoringOutStatus(piece) {
    //     let fieldsArr = [];
    //         //Storing check
    //         if (piece.storing_out_date) {
    //             fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success" disabled
    //                title="Completed At ${piece.storing_out_date} By: ${piece.storing_out_user.name}"></i>`)
    //         } else {
    //             fieldsArr.push(`
    //                 <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
    //                     <i class="fa fa-hourglass-half"></i>
    //                 </button>`)
    //         }
    //
    //         //Storing QC check
    //        /* if (piece.storing_qc_status_id === null) {
    //             fieldsArr.push(piece.storing_out_date ? `
    //                 <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_storing_qc" disabled>
    //                      <!--     <i class="fa fa-check"></i>-->
    //                   <i class="fa fa-hourglass-half"></i>
    //                 </button>` : `
    //                 <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
    //                     <i class="fa fa-hourglass-half"></i>
    //                 </button>`)
    //         } else if (piece.storing_qc_status_id == 1) {
    //             fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success" disabled
    //                title="QC Accepted at ${piece.storing_qc_date}, by ${piece.storing_qc_inspector.name}, Notes : ${piece.storing_qc_note}"></i>`)
    //         } else if (piece.storing_qc_status_id == 2) {
    //             fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" disabled
    //                title="QC Rejected at ${piece.storing_qc_date}, by ${piece.storing_qc_inspector.name}, Notes : ${piece.storing_qc_note}"></i>`)
    //         } else if (piece.storing_qc_status_id == 3) {
    //             fieldsArr.push(`
    //                 <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_storing_qc" disabled
    //                         title="QC put piece Onhold at ${piece.storing_qc_date}, by ${piece.storing_qc_inspector.name}, Notes : ${piece.storing_qc_note}">
    //                     <i class="fa fa-pause"></i>
    //                 </button>`)
    //         } else if (piece.storing_qc_status_id == 4) {
    //             fieldsArr.push(`
    //                 <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_storing_qc" disabled
    //                         title="QC returned piece to packing at ${piece.storing_qc_date}, by ${piece.storing_qc_inspector.name}, Notes : ${piece.storing_qc_note}"
    //                         ${piece.storing_out_date ? '' : 'disabled'}>
    //                 <i class="fa fa-repeat"></i>
    //                 </button>`)
    //         }*/
    //
    //
    //     return fieldsArr;
    // }

    function getShippingStatus(piece) {
        let fieldsArr = [];
        if (piece.shipping_date) {
            fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success" disabled
                   title="Shipping received At ${piece.shipping_date} By: ${piece.shipping_user.name}"></i>`)
        } else if (
             piece.storing_qc_status_id == 1 && !piece.shipping_date ) {
            fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_shipping_received" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
        } else {
            fieldsArr.push(`
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
        }
        return fieldsArr;
    }

    function getDeliveryStatus(piece) {
        let fieldsArr = [];
        if (piece.delivery_date) {
            fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success" disabled
                   title="Delivered  At ${piece.delivery_date} By: ${piece.delivery_user.name}"></i>`)
        } else {
            fieldsArr.push(`
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
        }

        //Delivery QC check
        if (piece.delivery_qc_status_id === null) {
            fieldsArr.push(piece.delivery_date ? `
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled title="waiting for QC action">
                    <i class="fa fa-check"></i>
                </button>` : `
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled title="waiting to reach delivery QC phase">
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
        } else if (piece.delivery_qc_status_id == 1) {
            fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success" disabled
                   title="QC Accepted at ${piece.delivery_qc_date}, by ${piece.delivery_qc_inspector.name}, Notes : ${piece.delivery_qc_note}"></i>`)
        } else if (piece.delivery_qc_status_id == 2) {
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger" disabled
                   title="QC Rejected at ${piece.delivery_qc_date}, by ${piece.delivery_qc_inspector.name}, Notes : ${piece.delivery_qc_note}"></i>`)
        } else if (piece.delivery_qc_status_id == 3) {
            fieldsArr.push(`
                <button class="btn btn-warning btn-icon-anim btn-square btn-xsm" disabled
                        title="QC put piece Onhold at ${piece.delivery_qc_date}, by ${piece.delivery_qc_inspector.name}, Notes : ${piece.delivery_qc_note}">
                    <i class="fa fa-pause"></i>
                </button>`)
        } else if (piece.delivery_qc_status_id == 4) {
            fieldsArr.push(`
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled
                        title="QC returned piece to fitup at ${piece.delivery_qc_date}, by ${piece.delivery_qc_inspector.name}, Notes : ${piece.delivery_qc_note}">
                <i class="fa fa-repeat"></i>
                </button>`)
        }
        return fieldsArr;
    }

    function getReturnStatus(piece) {
        let fieldsArr = [];
        if (piece.return_date) {
            fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success" disabled
                   title="Returned At ${piece.return_date} By: ${piece.return_user ? piece.return_user.name : ''}"></i>`)
        } else {
            fieldsArr.push(`
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
        }

        //Return QC check
        if (piece.return_qc_status_id == 1) {
            /*fieldsArr.push(piece.return_by ? `
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc">
                    <i class="fa fa-check"></i>
                </button>` : `
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-check-circle "></i>
                </button>`)*/
            fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success" disabled
                   title="QC Accepted at ${piece.return_qc_date}, by ${piece.return_qc_inspector.name}, Notes : ${piece.return_qc_note}"></i>`);

        } else if (piece.return_qc_status_id == 2) {
            fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger"
                   title="QC Rejected at ${piece.return_qc_date}, by ${piece.return_qc_inspector.name}, Notes : ${piece.return_qc_note}"></i>`)
        } else
        /*if (piece.return_qc_status_id === null) */{
            fieldsArr.push(/*piece.return_date && piece.return_by ? `
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc">
                    <i class="fa fa-check"></i>
                </button>` : */`
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
        } /*else*/
        /* else if (piece.return_qc_status_id == 3) {
            fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_return_qc"
                        title="QC put piece Onhold at ${piece.return_qc_date}, by ${piece.return_qc_inspector.name}, Notes : ${piece.return_qc_note}">
                    <i class="fa fa-pause"></i>
                </button>`)
        } else if (piece.return_qc_status_id == 4) {
            fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc"
                        title="QC returned piece to fitup at ${piece.return_qc_date}, by ${piece.return_qc_inspector.name}, Notes : ${piece.return_qc_note}"
                        ${piece.return_date ? '' : 'disabled'}>
                <i class="fa fa-repeat"></i>
                </button>`)
        }*/
        return fieldsArr;
    }

    function getPieceOptions(piece){
        let fieldsArr = [];
        let parts = encodeURIComponent(JSON.stringify(piece.mark.parts));
        fieldsArr.push(
            `<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                <i class="ti-more"></i>
            </button>
            <div class="tbl_options_div hidden">
                <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm" title="Print Item Barcode" onclick="print_barcode('${piece.barcode}')">
                    <i class="fa fa-qrcode"></i>
                </button>
                @if(auth()->user()->hasPermission('Pieces', 'Update'))
                    <a href="{{route('pieces.edit','' )}}/${piece.id}" class="btn_edit_single_piece" title="Edit Piece Data">
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                <i class="fa fa-pencil"></i>
                            </button>
                    </a>
                @endif
                @if(auth()->user()->hasPermission('Piece Marks Drawing', 'Read'))
                 <a href="{{ route('pieceMarks.downloadDrawing','') }}/${piece.mark.id}" target="_blank">
                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm" title="Download Piece Mark Drawing">
                            <i class="fa fa-download"></i>
                        </button>
                  </a>
            @endif
            @if(auth()->user()->hasPermission('Pieces', 'Delete'))
            <form class="inline-block frm_del_vtype" method="post" action="{{route('pieces.delete','' )}}/${piece.id} ">
                        @csrf
            @method('DELETE')
            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" title="Delete Piece">
                <i class="fa fa-trash"></i>
            </button>
        </form>
@endif
                <button type="button" class="btn btn-warning btn-icon-anim btn-square btn-xsm" title="Piece Details" onclick="showPieceDetails(
                '${piece.barcode}',
                    '${piece.mark.profile_name.name}',
                    '${piece.mark.profile_size.name}',
                    '${piece.mark.length.value}',
                    '${piece.mark.area}',
                    '${piece.mark.weight}',
                    '${piece.mark.building.name}',
                    '${piece.mark.building.zone.name}',
                    '${piece.mark.building.zone.job.contract.Name}',
                    '${parts}'
                    )">
                        <i class="fa fa-info-circle"></i>
                    </button>
                    <button data-piece_id="${piece.id}" type="button" class="btn btn-default btn-icon-anim btn-square btn-xsm get_logs_btn"
                    title="Piece History">
                        <i class="fa fa-history"></i>
                </button>
            </div>`
        );
        return fieldsArr;
    }

    $(document).ready(function(){
        var vSettingsPopover ={
            html        : true,
            selector    : 'button.btn_options_popover',
            placement   : $('html').css('direction')=="rtl"?'right':"left",
            content     : function(){
                return $(this).next('div').html();
            },
            animation   : true
        }

        $('body').on('click', 'button.btn_preparation_complete,button.btn_fitup_complete,button.btn_welding_complete,button.btn_galvanize_send,button.btn_galvanize_receive,button.btn_paint_complete,button.btn_packing_complete,button.btn_shipping_received,button.btn_delivery_complete,button.btn_return_complete', function () {
            $(this).prop('disabled', true);
            let actionType  = '';
            let piece_id    = $(this).data('piece_id');
            if ($(this).hasClass('btn_preparation_complete')) {
                actionType = 'preparation';
            } else if ($(this).hasClass('btn_fitup_complete')) {
                actionType = 'fitup';
            } else if ($(this).hasClass('btn_welding_complete')) {
                actionType = 'welding';
            } else if ($(this).hasClass('btn_galvanize_send')) {
                actionType = 'galvanization_send';
            } else if ($(this).hasClass('btn_galvanize_receive')) {
                actionType = 'galvanization_receive';
            } else if ($(this).hasClass('btn_paint_complete')) {
                actionType = 'paint';
            } else if ($(this).hasClass('btn_packing_complete')) {
                actionType = 'packing';
            } else if ($(this).hasClass('btn_storing_complete')) {
                actionType = 'storing';
            } else if ($(this).hasClass('btn_shipping_received')) {
                actionType = 'shipping';
            } else if ($(this).hasClass('btn_delivery_complete')) {
                actionType = 'delivery';
            } else if ($(this).hasClass('btn_return_complete')) {
                actionType = 'return';
            }
            if(actionType == 'preparation' || actionType == 'fitup' || actionType == 'welding'){
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('foreman.areas')}}",
                    dataType: 'json',
                    beforeSend: function () {
                        $('select#sel_action_area').empty();
                        blockElement($('body'));
                    },
                    success: function (data) {
                        if (data.success && data.areas.length>0) {
                            if (data.success && data.areas.length==1) {
                                perform_piece_action(piece_id,actionType);
                            }else{
                                data.areas.forEach(function(area){
                                    $('select#sel_action_area').append(`<option value="${area.id}">${area.en_name}</option>`)
                                });
                                $('select#sel_action_area').select2().trigger('change');
                                $('input#foreman_action_area_piece_id').val(piece_id);
                                $('input#foreman_area_action').val(actionType);
                                $('div#foreman_action_area_modal').modal();
                            }
                        } else {
                            showError("Error", data.message);
                        }
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                        $(this).prop('disabled', false);
                    }
                });
            }else{
                perform_piece_action(piece_id,actionType);
            }

        })

        $('body').on('click', 'button.btn_preparation_qc,button.btn_fitup_qc,button.btn_welding_qc,button.btn_galvanize_send_qc,button.btn_galvanize_receive_qc,button.btn_paint_qc,button.btn_packing_qc,button.btn_delivery_qc,button.btn_return_qc', function () {
            let actionType = '';
            let piece_id = $(this).data('piece_id');
            if ($(this).hasClass('btn_preparation_qc')) {
                actionType = 'preparation';
            }
            if ($(this).hasClass('btn_fitup_qc')) {
                actionType = 'fitup';
            } else if ($(this).hasClass('btn_welding_qc')) {
                actionType = 'welding';
                galvCheck = true;
            } else if ($(this).hasClass('btn_galvanize_send_qc')) {
                actionType = 'galvanization_send';
            } else if ($(this).hasClass('btn_galvanize_receive_qc')) {
                actionType = 'galvanization_receive';
            } else if ($(this).hasClass('btn_paint_qc')) {
                actionType = 'paint';
            } /*else if ($(this).hasClass('btn_packing_qc')) {
                actionType = 'packing';
            } else if ($(this).hasClass('btn_storing_qc')) {
                actionType = 'storing';
            }*/ else if ($(this).hasClass('btn_delivery_qc')) {
                actionType = 'delivery';
            } else if ($(this).hasClass('btn_return_qc')) {
                actionType = 'return';
            }
            $('input#inscpect_piece_id').val(piece_id);
            $('input#inscpect_action').val(actionType);
            $('div#piece_qc_inspection_modal').modal();
        });

        $('button#btn_submit_inspect_action').click(function () {
            let submitQCButton = $(this); // Store a reference to the button
            submitQCButton.prop('disabled', true);
            let dataObj = {
                id: $('input#inscpect_piece_id').val(),
                action: $('input#inscpect_action').val(),
                inspection: $('select#sel_inspect_status').val(),
                qc_status_notes: $('#qc_status_notes').val()
            };
            if($('#piece_table').length===0){
                dataObj.status_id   = localStorage.getItem('status_id')
            }
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('pieces.completeQCAction')}}",
                dataType: 'json',
                type: 'POST',
                data: dataObj,
                beforeSend: function () {
                    blockElement($('div#piece_qc_inspection_modal'));
                },
                success: function (data) {
                    if (data.success) {
                        showSuccess("Success", data.message);
                        $('input#inscpect_piece_id').val('');
                        $('input#inscpect_action').val('');
                        $('#qc_status_notes').val('');
                        $('select#sel_inspect_status').val('1').trigger('change');
                        $('div#piece_qc_inspection_modal').modal('hide');

                        if($('#pieces_table').length===1){
                            reloadPiecesTable($('#pieces_table').DataTable(), data.building, data.pieces, data.status);
                        }else if($('#piece_table').length===1){
                            $('input#piece_barcode').trigger('change');
                        }
                    }
                },
                error: function () {
                    showError('error', 'Unexpected error occurred');
                },
                complete: function () {
                    $('div#piece_qc_inspection_modal').unblock();
                    // Re-enable the button again after AJAX call completes
                    submitQCButton.prop('disabled', false);
                }
            });

        });

        $('button#btn_submit_foreman_action').click(function () {
                let piece_id    = parseInt($('input#foreman_action_area_piece_id').val());
                let action_type = $('input#foreman_area_action').val();
                let area_id     = parseInt($('select#sel_action_area').val());
                if(isNaN(piece_id) || action_type.length < 1 || isNaN(area_id)){
                    showError('Error', "Invalid action data");
                }else{
                    perform_piece_action(piece_id,action_type,area_id);
                    $('div#foreman_action_area_modal').modal('hide');
                }
        });

        $('body').on('click', function (e) {
            if((!$(e.target).hasClass('btn_options_popover')) &&(!$(e.target).parents('.btn_options_popover').length) && !$(e.target).hasClass('popover-content')){
                $('button.btn_options_popover').popover('hide');
            }
        });

        $('body').on('click','button.btn_options_popover',function(){
            $('button.btn_options_popover').popover('hide');
        });

        $('body').popover(vSettingsPopover);

        $('body').on('click','button.frm_del_vtype_submit',function () {
            var clickedButton = $(this);
            swal({
                title: "هل تريد حقا حذف العنصر ؟",
                text: "سيتم حذف العنصر نهائيا من النظام",
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: "حذف العنصر",
                cancelButtonText: "إلغاء",
                closeOnConfirm: false
            }, function (isConfirmed) {
                if (isConfirmed) {
                    let actionUrl = clickedButton.closest('form').attr('action');
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: actionUrl,
                        dataType: 'json',
                        type: 'delete',
                        success: function (data) {
                            showSuccess('Success', data.message);
                            $('table#pieces_table').DataTable().draw();
                        },
                        error: function (data) {
                            //showError('error', data.message);
                            if (typeof (data.responseJSON.message) !== "undefined")
                                showError('error', data.responseJSON.message);
                            else
                                showError('error', 'Unexpected error occurred');
                        }
                    });
                } else {
                    return false;
                }
            });
        });

        $('body').on('click' , 'button.get_logs_btn',function(){
            let piece_id    = $(this).data('piece_id');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('pieces.logs')}}",
                dataType: 'json',
                type: 'POST',
                data: {
                    id: piece_id,
                },

                beforeSend: function() {
                    $('table#piece_history_table tbody').empty();
                    $('table#piece_history_table').DataTable().clear().destroy();
                },
                success: function(res) {
                    $.each(res, function(i, item) {
                        var $tr = $('<tr>').append(
                            $('<td>').text(i+1),
                            $('<td>').text(item.action_type ),
                            $('<td>').text(item.action_description),
                            $('<td>').text( item.user.name),
                            $('<td>').text(item.action_date)
                        ).appendTo('#history');
                    });
                    $('table#piece_history_table').DataTable();
                    $('div#piece_history_modal').modal();
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
            });
        });

        $('body').on('click','a.btn_edit_single_piece',function(e){
            e.preventDefault();
            let url=$(this).attr('href');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url,
                dataType: 'json',
                success: function(data){
                    let piece = data.data.piece;
                    $('#single_piece_id').val(piece.id);
                    $('#revision_num').val(piece.revision);
                    $('#quantity').val(1).attr('disabled',true);

                    $('div#single_piece_modal').modal();
                    $('#sp_job_id').val(piece.mark.building.zone.job.id).trigger('change',piece);

                }, error:function(reject){
                    showError('Error',reject.responseJSON.message)
                }

            })
        });

        $('#item_barcode_print').on('click', function() {
            var divContents     = $('div#div_item_barcode_print').html();
            var is_bar_printer  = $('input#prntr_type_barcode').is(':checked');
            var a = window.open();
            a.document.write('<html>');
            a.document.write('<body>');
            if(is_bar_printer){
                a.document.write('<div>');
                a.document.write(divContents);
                a.document.write('</div>');
            }else{
                a.document.write('<table style="width: 100%;">');
                for(rcount=1;rcount<=3;rcount++){
                    a.document.write('<tr>');
                    for(ccount=1;ccount<=3;ccount++){
                        a.document.write('<td>');
                        a.document.write(divContents);
                        a.document.write('</td>');
                    }
                    a.document.write('</tr>');
                }
                a.document.write('</table>');
            }
            a.document.write('</body></html>');
            a.document.close();
            a.onafterprint = window.close;
            a.print();
        });
    });

    function print_barcode(code){
        $("div#item_barcode").empty();
        new QRCode($("div#item_barcode")[0], code);
        $('div#modal_barcode').modal();
    }

    function showPieceDetails(barcode,profName,profSize,length,area,weight,building,zone,job,parts){
        let pieceParts = JSON.parse(decodeURIComponent(parts));
        $('table#piece_details_table tbody tr:eq(0) td:eq(0)').html(barcode);
        $('table#piece_details_table tbody tr:eq(0) td:eq(1)').html(profName);
        $('table#piece_details_table tbody tr:eq(0) td:eq(2)').html(profSize);
        $('table#piece_details_table tbody tr:eq(1) td:eq(0)').html(length);
        $('table#piece_details_table tbody tr:eq(1) td:eq(1)').html(area);
        $('table#piece_details_table tbody tr:eq(1) td:eq(2)').html(weight);
        $('table#piece_details_table tbody tr:eq(2) td:eq(0)').html(building);
        $('table#piece_details_table tbody tr:eq(2) td:eq(1)').html(zone);
        $('table#piece_details_table tbody tr:eq(2) td:eq(2)').html(job);
        $('button.btn_options_popover').popover('hide');
        $('div#piece_details_modal').modal();

        $('table#piece_parts_table tbody').empty();
        $('table#piece_parts_table').DataTable().clear().destroy();
        if(pieceParts.length>0){
            pieceParts.forEach(function(part,idx){
                $('table#piece_parts_table tbody').append(`
                        <tr>
                            <td >${idx+1}</td>
                            <td >${part.building_part.name}</td>
                            <td >${part.building_part.profile_size.name}</td>
                            <td >${part.building_part.grade.name}</td>
                            <td >${part.building_part.length.value}</td>
                            <td >${part.building_part.weight}</td>
                            <td >${part.quantity}</td>
                        </tr>
                    `);
            });
        }
        $('table#piece_parts_table').DataTable();
    }

    function perform_piece_action(piece_id,actionType,area_id = null){
        let dataObject = {
            id: piece_id,
            action: actionType
        }
        if(area_id!==null){
            dataObject.area = area_id;
        }
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ route('pieces.completeAction')}}",
            dataType: 'json',
            type: 'POST',
            data: dataObject,
            beforeSend: function () {
                blockElement($('body'));
            },
            success: function (data) {
                if (data.success) {
                    showSuccess("Success", data.message);
                    if ($('#pieces_table').length === 1) {
                        reloadPiecesTable($('#pieces_table').DataTable(), data.building, data.pieces, data.status);
                    } else if ($('#piece_table').length === 1) {
                        $('input#piece_barcode').trigger('change');
                    }
                } else {
                    showError("Error", data.message);
                }
            },
            error: function () {
                showError('error', 'Unexpected error occurred');
            },
            complete: function () {
                $('body').unblock();
            }
        });
    }
</script>
